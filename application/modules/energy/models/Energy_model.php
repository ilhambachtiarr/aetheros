<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Energy_model extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    // ----------------------------------------------------------------
    // BODY PROFILE & WEIGHT TRACKING (enhanced V2 for Body Fat %)
    // ----------------------------------------------------------------

    /**
     * Get user body profile (single row)
     * @return object|null
     */
    public function get_body_profile()
    {
        $profile = $this->db->get_where('body_profile', ['user_id' => $this->get_user_id()])->row();
        if (!$profile) {
            // Default seed fallback
            $profile = (object)[
                'height_cm'               => 175.0,
                'initial_weight_kg'       => 70.0,
                'target_weight_kg'        => 72.0,
                'target_body_fat_percent' => 15.0,
            ];
        }
        return $profile;
    }

    /**
     * Update body profile (height, initial weight, target weight, target body fat)
     * @param float $height
     * @param float $initial
     * @param float $target
     * @param float|null $target_fat
     * @return bool
     */
    public function update_body_profile($height, $initial, $target, $target_fat = null)
    {
        $data = [
            'height_cm'               => (float) $height,
            'initial_weight_kg'       => (float) $initial,
            'target_weight_kg'        => (float) $target,
            'target_body_fat_percent' => ($target_fat !== null && $target_fat > 0) ? (float) $target_fat : NULL,
        ];

        $existing = $this->db->get_where('body_profile', ['user_id' => $this->get_user_id()])->row();
        if ($existing) {
            $this->db->where('user_id', $this->get_user_id());
            $result = $this->db->update('body_profile', $data);
        } else {
            $data['user_id'] = $this->get_user_id();
            $result = $this->db->insert('body_profile', $data);
        }

        if ($result) {
            $this->log_action("Body Profile updated: Tinggi {$height}cm, Target {$target}kg");
        }
        return $result;
    }

    /**
     * Get all weight logs ordered chronologically for Chart.js
     * @return array
     */
    public function get_weight_logs()
    {
        return $this->db
            ->order_by('log_date', 'ASC')
            ->order_by('id', 'ASC')
            ->get('weight_logs')
            ->result();
    }

    /**
     * Add weight log entry (V2: handles body_fat_percent)
     * @param float $weight
     * @param string $date
     * @param string|null $note
     * @param float|null $body_fat
     * @return bool
     */
    public function add_weight_log($weight, $date, $note = null, $body_fat = null)
    {
        $data = [
            'weight_kg'        => (float) $weight,
            'body_fat_percent' => ($body_fat !== null && $body_fat > 0) ? (float) $body_fat : NULL,
            'log_date'         => $date,
            'note'             => $note ?: NULL,
        ];
        $result = ($data['user_id'] = $this->get_user_id()) && $this->db->insert('weight_logs', $data);
        if ($result) {
            $fat_str = $data['body_fat_percent'] ? ", Body Fat {$data['body_fat_percent']}%" : "";
            $this->log_action("Weight Log recorded: {$weight} kg{$fat_str} on {$date}");
        }
        return $result;
    }

    /**
     * Delete weight log entry
     * @param int $id
     * @return bool
     */
    public function delete_weight_log($id)
    {
        $row = $this->db->get_where('weight_logs', ['user_id' => $this->get_user_id(), 'id' => $id])->row();
        if (!$row) return false;

        $this->db->where('user_id', $this->get_user_id())->where('id', $id);
        $result = $this->db->delete('weight_logs');
        if ($result) {
            $this->log_action("Weight Log [ID {$id}] deleted: {$row->weight_kg}kg on {$row->log_date}");
        }
        return $result;
    }

    // ----------------------------------------------------------------
    // WORKOUT PROGRAMS & SAFE DELETE
    // ----------------------------------------------------------------

    /**
     * Get all workout programs ordered by day of week
     * @return array
     */
    public function get_workout_programs()
    {
        $days_order = "'senin','selasa','rabu','kamis','jumat','sabtu','minggu'";
        return $this->db
            ->order_by("FIELD(day_of_week, {$days_order})", 'ASC', false)
            ->get('workout_programs')
            ->result();
    }

    /**
     * Add or update workout program for a day
     * @param array $data
     * @return bool
     */
    public function save_workout_program($data)
    {
        if (!empty($data['id'])) {
            $id = $data['id'];
            unset($data['id']);
            $this->db->where('id', $id);
            $result = $this->db->update('workout_programs', $data);
            $action = "updated";
        } else {
            $result = ($data['user_id'] = $this->get_user_id()) && $this->db->insert('workout_programs', $data);
            $action = "created";
        }

        if ($result) {
            $this->log_action("Workout Program {$action}: Hari {$data['day_of_week']} — {$data['focus_area']}");
        }
        return $result;
    }

    /**
     * SAFE DELETE WORKOUT PROGRAM — PRD Hard Constraint
     * Sets energy_logs.workout_program_id = NULL before deleting workout_program row
     * @param int $id
     * @return bool
     */
    public function delete_workout_program_safe($id)
    {
        $prog = $this->db->get_where('workout_programs', ['user_id' => $this->get_user_id(), 'id' => $id])->row();
        if (!$prog) return false;

        $linked = $this->db->where('user_id', $this->get_user_id())->where('workout_program_id', $id)->count_all_results('energy_logs');
        $this->db->where('workout_program_id', $id)->update('energy_logs', ['workout_program_id' => NULL]);

        $this->db->where('id', $id);
        $result = $this->db->delete('workout_programs');

        if ($result) {
            $this->log_action(
                "Workout Program SAFE DELETED [ID {$id}]: Hari {$prog->day_of_week} ({$prog->focus_area}). "
                . "{$linked} linked energy log(s) disassociated (workout_program_id set to NULL)."
            );
        }
        return $result;
    }

    // ----------------------------------------------------------------
    // ENERGY LOGS (GYM & QUALITY TIME)
    // ----------------------------------------------------------------

    /**
     * Get all energy logs with program name join
     * @return array
     */
    public function get_energy_logs()
    {
        $this->db->select('energy_logs.*, workout_programs.focus_area, workout_programs.day_of_week');
        $this->db->from('energy_logs');
        $this->db->join('workout_programs', 'workout_programs.id = energy_logs.workout_program_id', 'left');
        $this->db->order_by('energy_logs.log_date', 'DESC');
        $this->db->order_by('energy_logs.id', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Add energy log entry
     * @param array $data
     * @return bool
     */
    public function add_energy_log($data)
    {
        if (empty($data['duration_hours'])) {
            $data['duration_hours'] = 1.0;
        }

        $result = ($data['user_id'] = $this->get_user_id()) && $this->db->insert('energy_logs', $data);
        if ($result) {
            $this->log_action("Energy Log recorded: '{$data['title']}' ({$data['log_type']}, {$data['duration_hours']} jam)");
        }
        return $result;
    }

    /**
     * Update energy log entry
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update_energy_log($id, $data)
    {
        $this->db->where('id', $id);
        $result = $this->db->update('energy_logs', $data);
        if ($result) {
            $this->log_action("Energy Log [ID {$id}] updated: '{$data['title']}'");
        }
        return $result;
    }

    /**
     * Delete energy log entry
     * @param int $id
     * @return bool
     */
    public function delete_energy_log($id)
    {
        $row = $this->db->get_where('energy_logs', ['user_id' => $this->get_user_id(), 'id' => $id])->row();
        if (!$row) return false;

        $this->db->where('user_id', $this->get_user_id())->where('id', $id);
        $result = $this->db->delete('energy_logs');
        if ($result) {
            $this->log_action("Energy Log [ID {$id}] deleted: " . ($row->title ?? 'Log'));
        }
        return $result;
    }

    // ----------------------------------------------------------------
    // WORKOUT CALENDAR DATA (V2)
    // ----------------------------------------------------------------

    /**
     * Get data formatted for Workout Calendar view (scheduled focus + actual logs for a month)
     * @param int|null $month
     * @param int|null $year
     * @return array
     */
    public function get_workout_calendar_data($month = null, $year = null)
    {
        $month = $month ?: (int) date('m');
        $year  = $year ?: (int) date('Y');

        $start_date = sprintf('%04d-%02d-01', $year, $month);
        $end_date   = date('Y-m-t', strtotime($start_date));

        // Actual logs in range
        $logs = $this->db->select('energy_logs.*, workout_programs.focus_area')
                         ->from('energy_logs')
                         ->join('workout_programs', 'workout_programs.id = energy_logs.workout_program_id', 'left')
                         ->where('log_date >=', $start_date)
                         ->where('log_date <=', $end_date)
                         ->get()
                         ->result();

        $logs_by_date = [];
        foreach ($logs as $l) {
            $logs_by_date[$l->log_date][] = $l;
        }

        // Active programs by day of week
        $programs = $this->get_workout_programs();
        $prog_by_day = [];
        $indonesian_days = [1 => 'senin', 2 => 'selasa', 3 => 'rabu', 4 => 'kamis', 5 => 'jumat', 6 => 'sabtu', 7 => 'minggu'];

        foreach ($programs as $p) {
            if ($p->is_active) {
                $prog_by_day[$p->day_of_week] = $p;
            }
        }

        // Generate calendar days
        $days_in_month = (int) date('t', strtotime($start_date));
        $calendar_days = [];

        for ($d = 1; $d <= $days_in_month; $d++) {
            $date_str = sprintf('%04d-%02d-%02d', $year, $month, $d);
            $day_num  = (int) date('N', strtotime($date_str)); // 1 (Mon) to 7 (Sun)
            $day_key  = $indonesian_days[$day_num];

            $scheduled_prog = $prog_by_day[$day_key] ?? null;
            $actual_logs    = $logs_by_date[$date_str] ?? [];

            $calendar_days[] = [
                'day'       => $d,
                'date'      => $date_str,
                'day_key'   => $day_key,
                'scheduled' => $scheduled_prog,
                'logs'      => $actual_logs,
                'has_gym'   => array_reduce($actual_logs, fn($carry, $item) => $carry || ($item->log_type === 'gym'), false),
                'has_qt'    => array_reduce($actual_logs, fn($carry, $item) => $carry || ($item->log_type === 'quality_time'), false),
            ];
        }

        return [
            'month'         => $month,
            'year'          => $year,
            'month_name'    => date('F Y', strtotime($start_date)),
            'calendar_days' => $calendar_days,
        ];
    }

    // ----------------------------------------------------------------
    // MOOD, SLEEP & RECOVERY (V2 — Well-being tracking, NOT in Alignment)
    // ----------------------------------------------------------------

    /**
     * Get recovery log for a specific date
     * @param string $date
     * @return object|null
     */
    public function get_recovery_log($date)
    {
        return $this->db->get_where('daily_recovery_logs', array_merge(['user_id' => $this->get_user_id()], (array)['log_date' => $date]))->row();
    }

    /**
     * Get today's recovery log
     * @return object|null
     */
    public function get_today_recovery()
    {
        return $this->get_recovery_log(date('Y-m-d'));
    }

    /**
     * Get recent recovery logs
     * @param int $limit
     * @return array
     */
    public function get_recent_recovery_logs($limit = 30)
    {
        return $this->db->order_by('log_date', 'DESC')
                        ->limit($limit)
                        ->get('daily_recovery_logs')
                        ->result();
    }

    /**
     * Save (upsert) daily recovery log
     * @param array $data
     * @return bool
     */
    public function save_recovery_log($data)
    {
        $date = $data['log_date'] ?? date('Y-m-d');
        $existing = $this->get_recovery_log($date);

        $payload = [
            'log_date'       => $date,
            'sleep_hours'    => max(0, min(24, (float) ($data['sleep_hours'] ?? 7.0))),
            'sleep_quality'  => in_array($data['sleep_quality'] ?? '', ['poor','fair','good','excellent'], true) ? $data['sleep_quality'] : 'good',
            'mood'           => in_array($data['mood'] ?? '', ['terrible','bad','neutral','good','great'], true) ? $data['mood'] : 'good',
            'recovery_score' => max(0, min(100, (int) ($data['recovery_score'] ?? 80))),
            'notes'          => !empty($data['notes']) ? trim($data['notes']) : NULL,
        ];

        if ($existing) {
            $this->db->where('id', $existing->id);
            $result = $this->db->update('daily_recovery_logs', $payload);
        } else {
            $result = ($payload['user_id'] = $this->get_user_id()) && $this->db->insert('daily_recovery_logs', $payload);
        }

        if ($result) {
            $this->log_action("Daily Recovery Log saved for {$date}: Sleep {$payload['sleep_hours']}j, Mood {$payload['mood']}, Score {$payload['recovery_score']}%");
        }
        return $result;
    }

    // ----------------------------------------------------------------
    // PROGRESS PHOTOS (UPLOAD & LOGGING)
    // ----------------------------------------------------------------

    /**
     * Get all progress photos ordered chronologically for Gallery Timeline
     * @return array
     */
    public function get_progress_photos()
    {
        return $this->db
            ->order_by('taken_at', 'DESC')
            ->order_by('id', 'DESC')
            ->get('progress_photos')
            ->result();
    }

    /**
     * Add progress photo record
     * @param string $path
     * @param string $date
     * @param string|null $notes
     * @return bool
     */
    public function add_progress_photo($path, $date, $notes = null)
    {
        $data = [
            'photo_path' => $path,
            'taken_at'   => $date,
            'notes'      => $notes ?: NULL,
        ];
        $result = ($data['user_id'] = $this->get_user_id()) && $this->db->insert('progress_photos', $data);
        if ($result) {
            $this->log_action("Progress Photo uploaded: {$path} on {$date}");
        }
        return $result;
    }

    /**
     * Delete progress photo record
     * @param int $id
     * @return object|null deleted row
     */
    public function delete_progress_photo($id)
    {
        $row = $this->db->get_where('progress_photos', ['user_id' => $this->get_user_id(), 'id' => $id])->row();
        if (!$row) return false;

        $this->db->where('user_id', $this->get_user_id())->where('id', $id);
        $result = $this->db->delete('progress_photos');

        if ($result) {
            if (!empty($row->photo_path)) {
                $full_path = FCPATH . 'writable/uploads/progress_photos/' . $row->photo_path;
                if (file_exists($full_path)) {
                    @unlink($full_path);
                }
            }
            $this->log_action("Progress photo [ID {$id}] deleted.");
        }
        return $result;
    }

    // ----------------------------------------------------------------
    // METRICS SUMMARY
    // ----------------------------------------------------------------

    /**
     * Get summary metrics for Energy Pillar (enhanced V2)
     * @return array
     */
    public function get_summary()
    {
        $profile     = $this->get_body_profile();
        $weight_logs = $this->get_weight_logs();
        $energy_logs = $this->get_energy_logs();
        $photos      = $this->get_progress_photos();
        $rec_logs    = $this->get_recent_recovery_logs(7);

        $latest_weight   = $profile->initial_weight_kg;
        $latest_body_fat = null;

        if (!empty($weight_logs)) {
            $last = end($weight_logs);
            $latest_weight = (float) $last->weight_kg;
            if ($last->body_fat_percent !== null) {
                $latest_body_fat = (float) $last->body_fat_percent;
            }
        }

        // BMI calculation: weight / (height_m ^ 2)
        $height_m = $profile->height_cm / 100;
        $bmi      = ($height_m > 0) ? round($latest_weight / ($height_m * $height_m), 1) : 0;

        $total_hours = 0;
        $gym_hours   = 0;
        $qt_hours    = 0;
        foreach ($energy_logs as $e) {
            $hrs = (float) $e->duration_hours;
            $total_hours += $hrs;
            if ($e->log_type === 'gym') $gym_hours += $hrs;
            if ($e->log_type === 'quality_time') $qt_hours += $hrs;
        }

        // 7-day Sleep & Recovery averages
        $avg_sleep    = 0;
        $avg_recovery = 0;
        if (!empty($rec_logs)) {
            $sum_sleep = 0;
            $sum_rec   = 0;
            foreach ($rec_logs as $r) {
                $sum_sleep += (float) $r->sleep_hours;
                $sum_rec   += (int) $r->recovery_score;
            }
            $avg_sleep    = round($sum_sleep / count($rec_logs), 1);
            $avg_recovery = (int) round($sum_rec / count($rec_logs));
        }

        return [
            'height_cm'               => $profile->height_cm,
            'initial_weight_kg'       => $profile->initial_weight_kg,
            'target_weight_kg'        => $profile->target_weight_kg,
            'target_body_fat_percent' => $profile->target_body_fat_percent,
            'latest_weight_kg'        => $latest_weight,
            'latest_body_fat_percent' => $latest_body_fat,
            'bmi'                     => $bmi,
            'total_hours'             => round($total_hours, 1),
            'gym_hours'               => round($gym_hours, 1),
            'qt_hours'                => round($qt_hours, 1),
            'total_photos'            => count($photos),
            'avg_sleep_7d'            => $avg_sleep,
            'avg_recovery_7d'         => $avg_recovery,
        ];
    }
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Auth_model — User authentication & Bcrypt password manager
 */
class Auth_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Register a new user with Bcrypt password hashing
     *
     * @param array $data ['name', 'email', 'password']
     * @return int|bool Insert ID on success or FALSE on failure
     */
    public function register_user($data)
    {
        // Check if email already exists
        if ($this->get_user_by_email($data['email'])) {
            return false;
        }

        $hash = password_hash($data['password'], PASSWORD_BCRYPT);

        $insert_data = [
            'name'       => trim($data['name']),
            'email'      => strtolower(trim($data['email'])),
            'password'   => $hash,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        if ($this->db->insert('users', $insert_data)) {
            $user_id = $this->db->insert_id();

            // Initialize default settings & body profile for new user
            $this->db->insert('user_settings', [
                'user_id'          => $user_id,
                'theme_preference' => 'night'
            ]);

            $this->db->insert('body_profile', [
                'user_id'          => $user_id,
                'height_cm'        => 170.0,
                'target_weight_kg' => 65.0
            ]);

            return $user_id;
        }
        return false;
    }

    /**
     * Verify login credentials using password_verify()
     *
     * @param string $email
     * @param string $password
     * @return object|bool User object on success or FALSE on failure
     */
    public function verify_login($email, $password)
    {
        $user = $this->get_user_by_email($email);
        if (!$user) {
            return false;
        }

        if (password_verify($password, $user->password)) {
            return $user;
        }

        return false;
    }

    /**
     * Get user by email
     */
    public function get_user_by_email($email)
    {
        return $this->db->get_where('users', ['email' => strtolower(trim($email))])->row();
    }

    /**
     * Get user by ID
     */
    public function get_user_by_id($id)
    {
        return $this->db->get_where('users', ['id' => (int)$id])->row();
    }

    /**
     * Generate password reset token
     */
    public function create_password_reset($email)
    {
        $user = $this->get_user_by_email($email);
        if (!$user) {
            return false;
        }

        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $this->db->where('email', $user->email)->delete('password_resets');

        $this->db->insert('password_resets', [
            'email'      => $user->email,
            'token'      => $token,
            'expires_at' => $expires,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return ['token' => $token, 'user' => $user];
    }

    /**
     * Verify reset token
     */
    public function verify_reset_token($token)
    {
        return $this->db
            ->where('token', $token)
            ->where('expires_at >', date('Y-m-d H:i:s'))
            ->get('password_resets')
            ->row();
    }

    /**
     * Reset password using token
     */
    public function update_password_by_token($token, $new_password)
    {
        $reset = $this->verify_reset_token($token);
        if (!$reset) {
            return false;
        }

        $new_hash = password_hash($new_password, PASSWORD_BCRYPT);

        $this->db->where('email', $reset->email)->update('users', [
            'password'   => $new_hash,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        $this->db->where('email', $reset->email)->delete('password_resets');

        return true;
    }
}

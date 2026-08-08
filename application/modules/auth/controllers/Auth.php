<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('auth/Auth_model');
    }

    /**
     * Login Page & Post Handler
     */
    public function login()
    {
        if ($this->is_logged_in()) {
            redirect('dashboard');
            return;
        }

        if ($this->input->method() === 'post') {
            $email    = trim($this->input->post('email', true));
            $password = $this->input->post('password', true);

            if (empty($email) || empty($password)) {
                $this->session->set_flashdata('error', 'Email dan password wajib diisi.');
                redirect('auth/login');
                return;
            }

            $user = $this->Auth_model->verify_login($email, $password);

            if ($user) {
                $session_data = [
                    'user_id'    => $user->id,
                    'user_name'  => $user->name,
                    'user_email' => $user->email,
                    'logged_in'  => true,
                ];
                $this->session->set_userdata($session_data);
                $this->_log_action("User login berhasil: {$user->email}");

                $this->session->set_flashdata('success', "Selamat datang kembali, {$user->name}!");
                redirect('dashboard');
                return;
            } else {
                $this->session->set_flashdata('error', 'Email atau password salah.');
                redirect('auth/login');
                return;
            }
        }

        $data['page_title'] = 'Masuk ke AetherOS';
        $this->load->view('auth/login', $data);
    }

    /**
     * Register Page & Post Handler
     */
    public function register()
    {
        if ($this->is_logged_in()) {
            redirect('dashboard');
            return;
        }

        if ($this->input->method() === 'post') {
            $name     = trim($this->input->post('name', true));
            $email    = trim($this->input->post('email', true));
            $password = $this->input->post('password', true);
            $confirm  = $this->input->post('password_confirm', true);

            if (empty($name) || empty($email) || empty($password)) {
                $this->session->set_flashdata('error', 'Semua field wajib diisi.');
                redirect('auth/register');
                return;
            }

            if (strlen($password) < 6) {
                $this->session->set_flashdata('error', 'Password minimal 6 karakter.');
                redirect('auth/register');
                return;
            }

            if ($password !== $confirm) {
                $this->session->set_flashdata('error', 'Konfirmasi password tidak cocok.');
                redirect('auth/register');
                return;
            }

            $user_id = $this->Auth_model->register_user([
                'name'     => $name,
                'email'    => $email,
                'password' => $password,
            ]);

            if ($user_id) {
                $this->_log_action("Registrasi akun baru: {$email}");
                $this->session->set_flashdata('success', 'Pendaftaran berhasil! Silakan masuk dengan akun Anda.');
                redirect('auth/login');
                return;
            } else {
                $this->session->set_flashdata('error', 'Email sudah terdaftar. Gunakan email lain atau silakan login.');
                redirect('auth/register');
                return;
            }
        }

        $data['page_title'] = 'Daftar Akun AetherOS';
        $this->load->view('auth/register', $data);
    }

    /**
     * Forgot Password Page & Post Handler
     */
    public function forgot_password()
    {
        if ($this->input->method() === 'post') {
            $email = trim($this->input->post('email', true));
            if (empty($email)) {
                $this->session->set_flashdata('error', 'Masukkan email Anda.');
                redirect('auth/forgot_password');
                return;
            }

            $res = $this->Auth_model->create_password_reset($email);
            if ($res) {
                $reset_url = base_url('auth/reset_password?token=' . $res['token']);
                $this->_log_action("Permintaan reset password untuk email: {$email}");
                $data['reset_token_url'] = $reset_url;
                $data['page_title'] = 'Instruksi Reset Password';
                $this->load->view('auth/forgot_password_success', $data);
                return;
            } else {
                $this->session->set_flashdata('error', 'Email tidak ditemukan dalam sistem.');
                redirect('auth/forgot_password');
                return;
            }
        }

        $data['page_title'] = 'Lupa Password';
        $this->load->view('auth/forgot_password', $data);
    }

    /**
     * Reset Password Form & Handler
     */
    public function reset_password()
    {
        $token = trim($this->input->get_post('token', true));
        if (empty($token)) {
            $this->session->set_flashdata('error', 'Token reset password tidak valid atau telah kadaluarsa.');
            redirect('auth/login');
            return;
        }

        $reset = $this->Auth_model->verify_reset_token($token);
        if (!$reset) {
            $this->session->set_flashdata('error', 'Token reset password tidak valid atau telah kadaluarsa.');
            redirect('auth/login');
            return;
        }

        if ($this->input->method() === 'post') {
            $password = $this->input->post('password', true);
            $confirm  = $this->input->post('password_confirm', true);

            if (strlen($password) < 6) {
                $this->session->set_flashdata('error', 'Password baru minimal 6 karakter.');
                redirect("auth/reset_password?token={$token}");
                return;
            }

            if ($password !== $confirm) {
                $this->session->set_flashdata('error', 'Konfirmasi password tidak cocok.');
                redirect("auth/reset_password?token={$token}");
                return;
            }

            if ($this->Auth_model->update_password_by_token($token, $password)) {
                $this->_log_action("Password berhasil diperbarui untuk: {$reset->email}");
                $this->session->set_flashdata('success', 'Password berhasil diperbarui! Silakan masuk dengan password baru.');
                redirect('auth/login');
                return;
            }
        }

        $data['token']      = $token;
        $data['email']      = $reset->email;
        $data['page_title'] = 'Ubah Password Baru';
        $this->load->view('auth/reset_password', $data);
    }

    /**
     * Logout Handler
     */
    public function logout()
    {
        $email = $this->session->userdata('user_email');
        if ($email) {
            $this->_log_action("User logout: {$email}");
        }

        $this->session->unset_userdata(['user_id', 'user_name', 'user_email', 'logged_in']);
        $this->session->sess_destroy();

        redirect('/');
    }
}

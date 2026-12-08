<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_user extends CI_Model {

    /**
     * Cek login. Mendukung password lama (MD5) dan hash baru (bcrypt).
     * Akun dengan MD5 otomatis di-upgrade ke bcrypt saat berhasil login.
     */
    public function cek_login($username, $password) {
        $user = $this->db->get_where('users', array('username' => $username, 'aktif' => 1))->row();
        if (!$user) {
            return false;
        }
        $hash = $user->password_hash;
        if (strlen($hash) === 32 && ctype_xdigit($hash)) {
            if (!hash_equals($hash, md5($password))) {
                return false;
            }
            $this->db->where('id', $user->id)->update('users', array('password_hash' => password_hash($password, PASSWORD_DEFAULT)));
        } elseif (!password_verify($password, $hash)) {
            return false;
        }
        $this->db->where('id', $user->id)->update('users', array('last_login' => date('Y-m-d H:i:s')));
        return $user;
    }
}

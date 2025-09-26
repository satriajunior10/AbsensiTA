<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class KaryawanAkunDibuat extends Mailable
{
    use Queueable, SerializesModels;

    public $nama;
    public $email;
    public $password;
    public $jabatan;
    public $nik;
    public $tanggalMasuk;

    /**
     * Create a new message instance.
     */
    public function __construct($nama, $email, $password, $jabatan, $nik, $tanggalMasuk)
    {
        $this->nama = $nama;
        $this->email = $email;
        $this->password = $password;
        $this->jabatan = $jabatan;
        $this->nik = $nik;
        $this->tanggalMasuk = $tanggalMasuk;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Akun Karyawan Telah Dibuat - RedCard Absensi System',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.karyawan-akun-dibuat',
            with: [
                'nama' => $this->nama,
                'email' => $this->email,
                'password' => $this->password,
                'jabatan' => $this->jabatan,
                'nik' => $this->nik,
                'tanggalMasuk' => $this->tanggalMasuk,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
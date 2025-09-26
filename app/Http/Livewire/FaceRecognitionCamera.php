<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Karyawan;

class FaceRecognitionCamera extends Component
{
    public $imageCapture;
    public $latitude;
    public $longitude;
    public $karyawanId;
    public $type;
    
    public function mount($type = 'masuk', $karyawanId = null)
    {
        $this->type = $type;
        
        if (!$karyawanId) {
            $user = Auth::user();
            $karyawan = Karyawan::where('user_id', $user->id)->first();
            $this->karyawanId = $karyawan->id;
        } else {
            $this->karyawanId = $karyawanId;
        }
    }
    
    public function render()
    {
        return view('livewire.face-recognition-camera');
    }
}

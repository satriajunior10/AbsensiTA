<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\SettingKantor;

class LocationPicker extends Component
{
    public $latitude;
    public $longitude;
    public $readOnly = false;
    
    public function mount($latitude = null, $longitude = null, $readOnly = false)
    {
        $this->latitude = $latitude;
        $this->longitude = $longitude;
        $this->readOnly = $readOnly;
        
        if (!$this->latitude || !$this->longitude) {
            $setting = SettingKantor::first();
            if ($setting) {
                $this->latitude = $setting->latitude;
                $this->longitude = $setting->longitude;
            }
        }
    }
    
    public function render()
    {
        return view('livewire.location-picker');
    }
}

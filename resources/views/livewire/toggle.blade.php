<?php

use App\Events\SwitchFlipped;
use Livewire\Volt\Component;
// use Illuminate\Console\View\Components\Component;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\On;

new class extends Component {
    public $toggleSwitch = false;


    // public function mount()
    // {
    //     $this->toggleSwitch = Cache::get('toggleSwitch', false);
    // }
    
    public function with()
    {
        $this->toggleSwitch = Cache::get('toggleSwitch', false);


        return [
            'toggleSwitch' =>$this->toggleSwitch,
        ];
    }


    public function flipSwitch()
    {
        Cache::forever('toggleSwitch', $this->toggleSwitch); #Menyimpan posisi baru ke memori rumah
        broadcast(new SwitchFlipped($this->toggleSwitch))->toOthers();  #Menyimpan posisi baru ke memori rumah
    }

    // #[On('echo:switch, SwitchFlipped')]  #SwitchFlipped event 
    // #[On('echo:switch, App\Events\SwitchFlipped')]
    // public function registerSwitchFlipped($payload)
    // {
    //     $this->toggleSwitch = $payload['toggleSwitch'];
    //     Cache::forever('toggleSwitch', $this->toggleSwitch); #Memperbarui memori rumah dengan posisi baru
    // }

    // #@entangle / localToggle = kabel dua arah antara saklar UI lokal dan properti Livewire; saat satu berubah, yang lain otomatis sinkron.
// wire:poll.1s
};
?>

<div wire:poll.1s x-data="{ localToggle: @entangle('toggleSwitch') }">
    <label for="toggleSwitch">
        <div>
            <input type="checkbox" id="toggleSwitch" x-model="localToggle"
                   x-on:change="$wire.call('flipSwitch', localToggle)" />
            <div></div>
            <div x-bind></div>
        </div>
    </label>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    window.Echo.channel('switch')
        .listen('App\\Events\\SwitchFlipped', (e) => {
            console.log("EVENT MASUK:", e);
        });
});
</script>

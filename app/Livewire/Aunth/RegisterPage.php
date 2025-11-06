<?php

namespace App\Livewire\Aunth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('register')]

class RegisterPage extends Component{

    public $name;
    public $email;
    public $password;

    // regis user
    public function save(){
        $this->validate([
            'name'=>'required|max-255',
            'email'=>'required|email|unique:users|max-255',
            'password'=>'required|min:6|max-255',
        ]);

        // save to database
        $user = User::create([
            'name'=>$this->name,
            'email'=>$this->email,
            'password'=> Hash::make($this->password),
        ]);
        //login user
        auth()->login($user);

        // rediach to home
        return redirect()->intended();
    }
    public function render(){
        return view('livewire.aunth.register-page');
    }
}

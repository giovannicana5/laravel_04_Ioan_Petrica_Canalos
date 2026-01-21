<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function homepage() {
        return view('welcome');
    }
    public  $employeers = [
        [
            'name' => 'Luigi',
            'surname' => 'Verdi',
            'role' => 'Gelataio'
        ],
        [
            'name' => 'Federico',
            'surname' => 'Gialli',
            'role' => 'Sarto'
        ],
        [
            'name' => 'Domenico',
            'surname' => 'Bianchi',
            'role' => 'Venditore di auto'
        ],
        [
            'name' => 'Filippo',
            'surname' => 'Neri',
            'role' => 'Pizzaiolo'
        ]
    ];
    public $shops = [
        [
            'name' => 'Gelateria',
            'merchandise' => 'Gelati'
        ],
        [
            'name' => 'Lusso',
            'merchandise' => 'Vestiti'
        ],
        [
            'name' => 'Fiat',
            'merchandise' => 'Auto'
        ],
        [
            'name' => 'Pizzeria',
            'merchandise' => 'Pizze'
        ],
    ];  
    public function aboutUs() {
        return view('about-us', ['employeers' => $this->employeers]);
    }
    public function markets() {
        return view('markets', ['shops' => $this->shops]);
    }
    public function aboutUsDetail($name) {
        foreach($this->employeers as $employeer) {
            if($name == $employeer['name']) {
                return view('about-us-detail', ['employeer' => $employeer]);
            }
        }    
    }
    public function marketsDetail($name) {
        foreach($this->shops as $shop) {
            if($name == $shop['name']) {
                return view('markets-detail', ['shop' => $shop]);
            }
        }
    }
}

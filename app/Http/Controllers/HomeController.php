<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\GymClass;
use App\Models\Package;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $facilities = Facility::all();
        $classes = GymClass::all();
        $packages = Package::all();
        $user = Auth::user();

        return view('home.index', [
            'pageTitle' => 'TriGym - Tempat Fitness Modern, Kelas Grup & Membership',
            'metaDescription' => 'TriGym adalah pusat kebugaran dengan peralatan modern, personal trainer bersertifikat, kelas yoga hingga HIIT, dan paket membership fleksibel.',
            'canonicalUrl' => route('home.index'),
            'header' => 'home',
            'footer' => 'legal',
            'script' => 'home',
            'user' => $user,
            'facilities' => $facilities,
            'classes' => $classes,
            'packages' => $packages,
        ]);
    }
}

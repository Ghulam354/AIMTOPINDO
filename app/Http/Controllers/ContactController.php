<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\KerjasamaMail;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        $lokasi = []; // isi 
        return view('hubungi-kami', compact('lokasi'));
    }

    public function kirim(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required',
            'no_telp'   => 'required',
            'email'     => 'required|email',
            'message'   => 'required',
        ]);

        $no = preg_replace('/[^0-9]/', '', $data['no_telp']);

        if (substr($no, 0, 1) === '0') {
            $no = '62' . substr($no, 1);
        }

        if (substr($no, 0, 2) !== '62') {
            $no = '62' . $no;
        }

        $data['no_telp'] = '+' . $no;

        Mail::to('ghulamzakynurrahman159@gmail.com')
            ->send(new KerjasamaMail($data));

        return redirect()->back()->with('success', __('app.success'));
    }
}

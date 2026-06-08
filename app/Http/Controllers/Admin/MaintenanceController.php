<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MaintenanceController extends Controller
{
    public function index()
    {
        return view('admin.maintenance', [
            'isActive' => SiteSetting::isMaintenanceMode(),
            'message' => SiteSetting::get('maintenance_message', 'Estamos realizando mejoras. Volveremos pronto.'),
        ]);
    }

    public function toggle()
    {
        $current = SiteSetting::isMaintenanceMode();
        SiteSetting::set('maintenance_mode', $current ? '0' : '1');

        $status = $current ? 'desactivado' : 'activado';
        return redirect()->route('admin.maintenance')->with('success', "Modo mantenimiento {$status}.");
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:12|confirmed',
        ]);

        SiteSetting::set('maintenance_password', Hash::make($request->password));

        return redirect()->route('admin.maintenance')->with('success', 'Contraseña de acceso actualizada.');
    }

    public function updateMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500',
        ]);

        SiteSetting::set('maintenance_message', $request->message);

        return redirect()->route('admin.maintenance')->with('success', 'Mensaje de mantenimiento actualizado.');
    }

    public function accessForm(Request $request)
    {
        if ($request->isMethod('get')) {
            return view('maintenance-access');
        }

        $request->validate([
            'password' => 'required|string',
        ]);

        $storedHash = SiteSetting::get('maintenance_password');

        if ($storedHash && Hash::check($request->password, $storedHash)) {
            $token = Str::random(64);
            SiteSetting::set('maintenance_bypass_token', hash('sha256', $token));
            $cookie = cookie('maintenance_bypass', $token, 60 * 24, null, null, true, true);
            return redirect('/')->withCookie($cookie);
        }

        return back()->withErrors(['password' => 'Contraseña incorrecta.']);
    }
}

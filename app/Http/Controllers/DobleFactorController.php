<?php

namespace App\Http\Controllers;

use App\Models\DobleFactor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class DobleFactorController extends Controller
{
    public function store(Request $request)
    {
        abort_if($request->user()->dobleFactor()->exists(), 409, 'Ya tienes un doble factor asociado.');
        $google2fa = app('pragmarx.google2fa');
        $secreto = $google2fa->generateSecretKey();

        $urlQr = $google2fa->getQRCodeUrl(
            config('app.name'),
            $request->user()->email,
            $secreto
        );

        DobleFactor::create([
            'secret' => $secreto,
            'usuario_id' => Auth::user()->id,
        ]);

        return response()->json([
            'msg' => 'Escanea el código QR con tu aplicación autenticadora.',
            'qr' => 'data:image/svg+xml;base64,' . base64_encode(QrCode::size(250)->generate($urlQr)),
        ]);
    }

    public function destroy(DobleFactor $doblefactor)
    {

        $doblefactor->delete();

        return response()->json([
            'msg' => 'Código eliminado',
        ]);
    }
}

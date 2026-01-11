<?php

namespace App\Http\Controllers;

use App\Models\Utilizador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UtilizadorController extends Controller
{
    private function auth(Utilizador $u)
    {
        if (!session()->has('user')) abort(403);

        $auth = session('user');

        if ($auth->email !== 'admin@email.com' && $auth->id !== $u->id) {
            abort(403);
        }
    }

    public function update(Request $request, $id)
    {
        $u = Utilizador::findOrFail($id);
        $this->auth($u);

        $data = $request->except(['_token', '_method']);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $u->update($data);

        return redirect()->back();
    }

    public function destroy($id)
    {
        $u = Utilizador::findOrFail($id);
        $this->auth($u);

        $u->delete();

        if (session('user')->id === $u->id) {
            session()->forget('user');
        }

        return redirect()->back();
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\AccesoJunta;
use App\Models\Junta;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccesoJuntaController extends Controller
{
    public function index()
    {
        $accesos = AccesoJunta::with(['junta', 'user'])->latest()->paginate(10);
        return view('accesos.index', compact('accesos'));
    }

    public function create()
    {
        // Load data for selects
        // Assuming we might have many users/juntas, we might want to load them via AJAX for the "innovative" select
        // But for initial load, let's pass some or rely on API.
        // For now, I'll pass all, but in a real large app, this should be AJAX.
        // Given the request for "innovative", I'll set up the view to use AJAX or a rich select.
        
        $juntas = Junta::select('id', 'name')->limit(100)->get(); // Limit for performance if many
        $users = User::select('id', 'name', 'email')->limit(100)->get();

        return view('accesos.create', compact('juntas', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_junta' => 'required|exists:gj_ju_juntas,id', // Assuming table name for Junta model
            'id_user' => 'required|exists:users,id',
            'expires_at' => 'nullable|date',
        ]);

        // Check for uniqueness manually or via validation, but we have a unique index.
        // Use updateOrCreate or just create.
        
        try {
            AccesoJunta::create($request->all());
            return redirect()->route('accesos.index')->with('success', 'Acceso concedido correctamente.');
        } catch (\Exception $e) {
            return back()->withErrors(['msg' => 'Error al crear el acceso: ' . $e->getMessage()]);
        }
    }

    public function edit($id)
    {
        $acceso = AccesoJunta::findOrFail($id);
        // For edit, we might need the specific junta/user loaded if not in the initial list
        $juntas = Junta::select('id', 'name')->where('id', $acceso->id_junta)->union(Junta::select('id', 'name')->limit(10))->get();
        $users = User::select('id', 'name', 'email')->where('id', $acceso->id_user)->union(User::select('id', 'name', 'email')->limit(10))->get();

        return view('accesos.edit', compact('acceso', 'juntas', 'users'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_junta' => 'required|exists:gj_ju_juntas,id',
            'id_user' => 'required|exists:users,id',
            'expires_at' => 'nullable|date',
        ]);

        $acceso = AccesoJunta::findOrFail($id);
        $acceso->update($request->all());

        return redirect()->route('accesos.index')->with('success', 'Acceso actualizado correctamente.');
    }

    public function destroy($id)
    {
        $acceso = AccesoJunta::findOrFail($id);
        $acceso->delete();

        return redirect()->route('accesos.index')->with('success', 'Acceso revocado correctamente.');
    }
    
    // API endpoints for searching (innovative select)
    public function searchUsers(Request $request)
    {
        $search = $request->get('q');
        $users = User::where('name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->select('id', 'name', 'email')
                    ->limit(20)
                    ->get();
        return response()->json($users);
    }

    public function searchJuntas(Request $request)
    {
        $search = $request->get('q');
        $juntas = Junta::where('name', 'like', "%$search%")
                    ->select('id', 'name')
                    ->limit(20)
                    ->get();
        return response()->json($juntas);
    }
}

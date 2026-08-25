<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\BuyerProfile;
use App\Models\ProducerProfile;
use App\Models\TransporterProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->filled('role'), fn ($query) => $query->where('role', $request->string('role')))

            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))

            ->when($request->filled('search'), function ($query) use ($request) {
                $term = '%' . $request->string('search') . '%';
                $query->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('phone', 'like', $term);
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        if ($request->is('api/*')) {
            return response()->json($users);
        }

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create', ['user' => new User()]);
    }

    public function store(UserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);

        // Créer automatiquement le profil associé
        if ($user->role === 'producer') {
            ProducerProfile::firstOrCreate(['user_id' => $user->id], ['producer_type' => 'individual']);
        } elseif ($user->role === 'buyer') {
            BuyerProfile::firstOrCreate(['user_id' => $user->id], ['buyer_type' => 'individual']);
        } elseif ($user->role === 'transporter') {
            TransporterProfile::firstOrCreate(['user_id' => $user->id]);
        }

        if ($request->is('api/*')) {
            return response()->json([
                'message' => 'Utilisateur créé avec succès.',
                'data' => $user->fresh(['producerProfile', 'buyerProfile', 'transporterProfile']),
            ], 201);
        }

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur créé avec succès.');
    }

    public function show(Request $request, User $user)
    {
        $user->load(['producerProfile', 'buyerProfile', 'transporterProfile']);

        if ($request->is('api/*')) {
            return response()->json($user);
        }

        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(UserRequest $request, User $user)
    {
        $data = $request->validated();

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        // Assurer le profil associé si le rôle a changé
        if ($user->role === 'producer') {
            ProducerProfile::firstOrCreate(['user_id' => $user->id], ['producer_type' => 'individual']);
        } elseif ($user->role === 'buyer') {
            BuyerProfile::firstOrCreate(['user_id' => $user->id], ['buyer_type' => 'individual']);
        } elseif ($user->role === 'transporter') {
            TransporterProfile::firstOrCreate(['user_id' => $user->id]);
        }

        if ($request->is('api/*')) {
            return response()->json([
                'message' => 'Utilisateur modifié avec succès.',
                'data' => $user->fresh(['producerProfile', 'buyerProfile', 'transporterProfile']),
            ]);
        }

        return redirect()->route('admin.users.show', $user)->with('success', 'Utilisateur modifié avec succès.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($request->user()->id === $user->id) {
            if ($request->is('api/*')) {
                return response()->json(['message' => 'Vous ne pouvez pas supprimer votre propre compte.'], 422);
            }
            return redirect()->route('admin.users.index')->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();

        if ($request->is('api/*')) {
            return response()->json(['message' => 'Utilisateur supprimé avec succès.']);
        }

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur supprimé avec succès.');
    }
}

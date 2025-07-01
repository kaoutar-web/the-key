<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\House;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Validation\Rule; // Ajoutez cette ligne
use Illuminate\Support\Str; // Ajoutez cette ligne pour Str::random()
class AdminAgentController extends Controller
{
    /**
     * Display a listing of the agents.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $agents = Agent::all();
        return view('admin.agents.index', compact('agents'));
    }

    /**
     * Show the form for creating a new agent.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.agents.create');
    }

    /**
     * Store a newly created agent in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'email' => 'required|email|unique:agents,email|unique:users,email',
        'password' => 'required|string|min:6',
        'cin' => 'nullable|string|max:255|unique:agents,cin',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'bio' => 'nullable|string',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

    $data = $request->all();

    if ($request->hasFile('photo')) {
        $path = $request->file('photo')->store('image_agent', 'public');
        $data['photo'] = $path;
    }

    // Créer l'agent
    $agent = Agent::create($data);

    // Créer également un utilisateur correspondant
    $user = new User();
    $user->name = $data['name'];
    $user->email = $data['email'];
    $user->password = bcrypt($data['password']);
    $user->role = 'agent';
    $user->agent_id = $agent->id;
    $user->save();

    return redirect()->route('admin.agents.index')
        ->with('success', 'Agent créé avec succès.');
}

    /**
     * Display the specified agent.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $agent = Agent::findOrFail($id);
        $houses = House::where('agent_id', $id)->get();
        $properties = Property::where('agent_id', User::where('agent_id', $id)->value('id'))->get();

        return view('admin.agents.show', compact('agent', 'houses', 'properties'));
        // return dd($properties);

    }

    /**
     * Show the form for editing the specified agent.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $agent = Agent::findOrFail($id);
        return view('admin.agents.edit', compact('agent'));
    }

    /**
     * Update the specified agent in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
  public function update(Request $request, $id)
{
    $agent = Agent::with('user')->findOrFail($id);

    $rules = [
        'name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'cin' => [
            'nullable',
            'string',
            'max:255',
            Rule::unique('agents', 'cin')->ignore($agent->id)
        ],
        'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'bio' => 'nullable|string',
    ];



    $validated = $request->validate($rules);

    // Gestion de la photo
    if ($request->hasFile('photo')) {
        Storage::disk('public')->delete($agent->photo ?? '');
        $validated['photo'] = $request->file('photo')->store('image_agent', 'public');
    }

    // Mise à jour de l'agent
    $agent->update($validated);

    // Mise à jour ou création de l'utilisateur
    if ($agent->user) {
        $agent->user->update([
            'name' => $validated['name'],
        ]);
    }

    return redirect()->route('admin.agents.index')
        ->with('success', 'Agent mis à jour avec succès.');
}
    /**
     * Remove the specified agent from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
{
    $agent = Agent::findOrFail($id);

    // Check if agent has any houses or properties
    $houseCount = House::where('agent_id', $id)->count();
    $propertyCount = Property::where('agent_id', $id)->count();

    if ($houseCount > 0 || $propertyCount > 0) {
        return redirect()->route('admin.agents.index')
            ->with('error', 'Cannot delete agent. They have assigned houses or properties.');
    }

    // Supprimer l'utilisateur associé s'il existe
    if ($agent->user) {
        $agent->user->delete();
    }

    // Delete photo if exists
    if ($agent->photo) {
        Storage::disk('public')->delete($agent->photo);
    }

    $agent->delete();

    return redirect()->route('admin.agents.index')
        ->with('success', 'promoteur deleted successfully.');
}

}

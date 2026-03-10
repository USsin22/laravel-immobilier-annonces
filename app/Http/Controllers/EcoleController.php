<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EcoleController extends Controller
{

    private array $eleves = [
        ['nom' => 'Aicha Saaoudi',    'note' => 19],
        ['nom' => 'Mohamed Rami',     'note' => 17],
        ['nom' => 'Mohamed Alaoui',   'note' => 16],
        ['nom' => 'Ahmed Bennani',    'note' => 14],
        ['nom' => 'Noura Tazi',       'note' => 14],
        ['nom' => 'Samar Rhaoussi',   'note' => 13],
        ['nom' => 'Aicha Siraj',      'note' => 10],
        ['nom' => 'Samiha Hakim',     'note' =>  9],
        ['nom' => 'Noura Alaoui',     'note' =>  7],
        ['nom' => 'Sami Tazi',        'note' =>  7],
        ['nom' => 'Rachida Kich',     'note' =>  6],
    ];


    public function accueil()
    {
        return view('accueil');
    }

    public function presentation()
    {
        return view('presentation');
    }

 
    public function resultats(Request $request)
    {
        $eleves = $this->eleves;

        if ($request->filled('nom')) {
            $nom = strtolower($request->input('nom'));
            $eleves = array_filter($eleves, function ($eleve) use ($nom) {
                return str_contains(strtolower($eleve['nom']), $nom);
            });
        }

        return view('resultats', ['eleves' => $eleves]);
    }

    public function contact()
    {
        return view('contact');
    }

    public function envoyerContact(Request $request)
    {
        $request->validate([
            'email'   => 'required|email',
            'message' => 'required|min:10',
        ]);


        return redirect()->route('contact')
                         ->with('success', 'Votre message a bien été envoyé !');
    }
}

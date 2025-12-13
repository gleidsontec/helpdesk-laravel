<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::all();
        return view('index', compact('tickets'));
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required',
            'descricao' => 'required',
            'prioridade' => 'required'
        ]);

        Ticket::create($request->all());
        return redirect()->route('tickets.index')->with('success', 'Chamado aberto!');
    }

    public function edit($id)
    {
        $ticket = Ticket::find($id);
        return view('edit', compact('ticket'));
    }

    public function update(Request $request, $id)
    {
        $ticket = Ticket::find($id);
        $ticket->update($request->all());
        return redirect()->route('tickets.index')->with('success', 'Chamado atualizado!');
    }

    public function destroy($id)
    {
        $ticket = Ticket::find($id);
        $ticket->delete();
        return redirect()->route('tickets.index')->with('success', 'Chamado excluído!');
    }
}
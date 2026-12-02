@extends('layouts.app')

@section('title', 'Detalhes do Chamado')

@section('content')

    <section class="mx-auto max-w-xl">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <h1 class="text-xl font-bold text-slate-900">Detalhes do Chamado #{{ $chamado->id }}</h1>
                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">
                    {{ $chamado->status }}
                </span>
            </div>

            <dl class="mt-6 space-y-4 text-sm">
                <div>
                    <dt class="font-medium text-slate-500">Título do Problema</dt>
                    <dd class="mt-1 font-semibold text-slate-900">{{ $chamado->titulo }}</dd>
                </div>
                <div>
                    <dt class="font-medium text-slate-500">Laboratório ou Local</dt>
                    <dd class="mt-1 text-slate-800">{{ $chamado->laboratorio }}</dd>
                </div>
                <div>
                    <dt class="font-medium text-slate-500">Prioridade</dt>
                    <dd class="mt-1 text-slate-800">{{ $chamado->prioridade }}</dd>
                </div>
            </dl>

            <div class="mt-6 flex items-center justify-end gap-3 border-t border-slate-100 pt-4">
                <a href="{{ route('chamados.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
                    Voltar
                </a>
                <a href="{{ route('chamados.edit', $chamado) }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition-colors">
                    Editar Chamado
                </a>
            </div>
        </div>
    </section>

@endsection

@extends('layouts.main')

@section('title', 'Editar Cadastro')

@section ('content')


<div class="container py-5">

    <h2 class="mb-4">Editar Usuário</h2>

    <div class="card shadow-sm">
        <div class="card-body">

            <!-- FORMULÁRIO DE EDIÇÃO -->
            <form action="/" method="POST">

                <!-- ID oculto -->
                <input type="hidden" name="id" value="1">

                <div class="mb-3">
                    <label class="form-label">Nome</label>
                    <input 
                        type="text" 
                        name="name" 
                        class="form-control" 
                        value="{{ $user->name }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input 
                        type="email" 
                        name="email" 
                        class="form-control" 
                        value=" {{ $user->email }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Data de Nascimento</label>
                    <input 
                        type="date" 
                        name="birth" 
                        class="form-control" 
                        value="{{ \Carbon\Carbon::parse($user->birth)->format('d/m/Y') }}"
                    >
                </div>

                <div class="d-flex justify-content-between">
                    <a href="/" class="btn btn-secondary">
                        Voltar
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Atualizar
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
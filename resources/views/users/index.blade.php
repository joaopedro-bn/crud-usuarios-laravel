@extends('layouts.main')

@section('title', 'Home')

@section ('content')


 <div class="container py-5">

    <h2 class="mb-4">Cadastro de Usuários</h2>

    <div class="card mb-5 shadow-sm">
        <div class="card-body">
            <form action="/" method="POST">
                
                <div class="mb-3">
                    <label class="form-label">Nome</label>
                    <input type="text" name="name" class="form-control" placeholder="Digite o nome" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Digite o email" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Data de Nascimento</label>
                    <input type="date" name="birth" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">
                    Cadastrar
                </button>

            </form>
        </div>
    </div>

    <h2 class="mb-3">Usuários Cadastrados</h2>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Nascimento</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ \Carbon\Carbon::parse($user->birth)->format('d/m/Y') }}</td>
                        <td>
                            <!-- EDITAR -->
                            <a class="btn btn-sm btn-secondary" href="/editar/{{ $user->id }}">
                                Editar
                            </a>

                            <!-- EXCLUIR -->
                            <form action="/delete/{{ $user->id }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Excluir</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>

</div>

<x-layout title="Contatti">
    <h1 class="mb-4">Contattami</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('contacts.send') }}" method="POST" class="card p-4">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nome</label>
            <input type="text" name="name" class="form-control" placeholder="Inserisci il tuo nome">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Inserisci la tua email">
        </div>

        <div class="mb-3">
            <label class="form-label">Messaggio</label>
            <textarea name="message" class="form-control" rows="5" placeholder="Scrivi il tuo messaggio"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Invia messaggio
        </button>
    </form>
</x-layout>
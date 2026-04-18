@extends('admin.layouts.app')

@section('content')
    <div class="container py-4">
        <h2 class="mb-4">Liste des Messages</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Lu</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Message</th>
                    <th>Utilisateur</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($messages as $index => $message)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <input type="checkbox"  class="form-check-input confirm-lu" data-id="{{ $message->id }}" {{ $message->confirmed ? 'checked' : '' }}>
                        </td>
                        <td>{{ $message->nom ?? ($message->user->name ?? 'N/A') }}</td>
                        <td>{{ $message->email ?? ($message->user->email ?? 'N/A') }}</td>
                        <td>{{ $message->telephone ?? 'N/A' }}</td>
                        <td>{{ $message->message }}</td>
                        <td>
                            @if($message->id_user)
                                {{ $message->type_user ?? 'Utilisateur' }}
                            @else
                                Visiteur
                            @endif
                        </td>
                        <td>{{ $message->created_at->format('d/m/Y H:i') }}</td>
                        
                        <td>
                            <button class="btn btn-primary btn-sm btn-repondre"
                                    data-bs-toggle="modal"
                                    data-bs-target="#repondreModal"
                                    data-id="{{ $message->id }}"
                                    data-email="{{ $message->email ?? ($message->user->email ?? '') }}"
                                    data-nom="{{ $message->nom ?? ($message->user->name ?? '') }}"
                            >
                                Répondre
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">Aucun message trouvé.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal de réponse -->
    <div class="modal fade" id="repondreModal" tabindex="-1" aria-labelledby="repondreModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('admin.messages.repondre') }}">
                @csrf
                <input type="hidden" name="message_id" id="message_id">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Répondre à <span id="modal-nom"></span></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        <p><strong>Email :</strong> <span id="modal-email"></span></p>
                        <div class="mb-3">
                            <label for="reponse" class="form-label">Message de réponse</label>
                            <textarea class="form-control" name="reponse" id="reponse" rows="5" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Envoyer</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>


            document.querySelectorAll('.btn-repondre').forEach(button => {
            button.addEventListener('click', function () {
                const id = this.dataset.id;
                const nom = this.dataset.nom;
                const email = this.dataset.email;

                document.getElementById('message_id').value = id;
                document.getElementById('modal-nom').innerText = nom;
                document.getElementById('modal-email').innerText = email;
            });
        });




    document.querySelectorAll('.confirm-lu').forEach(checkbox => {
            checkbox.addEventListener('change', function () {
                const messageId = this.dataset.id;
                const isChecked = this.checked;

                fetch(`/admin/messages/${messageId}/lu`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ lu: isChecked })
                }).then(res => res.json())
                    .then(data => console.log(data.message));
            });
        });
    </script>
@endsection

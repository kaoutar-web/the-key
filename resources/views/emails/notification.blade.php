<!-- resources/views/emails/notification.blade.php -->

<p>Bonjour {{ $agent->name }},</p>

<p>Vous avez reçu un nouveau message d'un utilisateur intéressé par la propriété suivante :</p>

<ul>
    <li><strong>Propriété :</strong> {{ $property->title }}</li>
    <li><strong>Nom de l'utilisateur :</strong> {{ $user->name }}</li>
    <li><strong>Téléphone :</strong> {{ $phone }}</li>
</ul>

<p><strong>Message :</strong><br>{{ $content }}</p>

<p>Cordialement,<br>L'équipe de la plateforme</p>

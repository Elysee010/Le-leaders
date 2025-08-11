<form method="POST" action="/booking">
    @csrf
    <select name="pack_id">
        @foreach($packs as $pack)
            <option value="{{ $pack->id }}">{{ $pack->name }} - {{ $pack->price }} FCFA</option>
        @endforeach
    </select>
    <input type="date" name="start_date">
    <input type="text" name="client_name" placeholder="Votre nom">
    <button type="submit">Réserver</button>
</form>

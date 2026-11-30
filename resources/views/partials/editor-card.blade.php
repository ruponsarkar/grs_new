<div class="grs-editor">
    <img src="{{ url('assets/img/editor-img/' . $data->image) }}" alt="{{ $data->name }}">
    <h5>{{ $data->name }}</h5>
    @if ($data->university)
        <div class="grs-ed-uni">{{ $data->university }}</div>
    @endif
    @if ($data->details)
        <div class="grs-ed-details">{{ $data->details }}</div>
    @endif
    @if ($data->profile)
        <a href="{{ $data->profile }}" target="_blank" rel="noopener"><i class="bi bi-link-45deg"></i> View profile</a>
    @endif
</div>

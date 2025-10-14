@props(['type', 'message'])
<div style="border:2px solid {{ $type === 'error' ? 'red' : 'green' }};
            padding:10px; margin-bottom:15px;">
  <strong>{{ ucfirst($type) }}:</strong> {{ $message }}
</div>

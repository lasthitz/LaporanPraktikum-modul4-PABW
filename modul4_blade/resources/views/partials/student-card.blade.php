<tr>
  <td>{{ $student['name'] }}</td>
  <td>{{ $student['major'] }}</td>
  <td>
    {{ $student['age'] }}
    @if($student['age'] >= 22)
      <span style="color:green;">(Senior)</span>
    @else
      <span style="color:orange;">(Junior)</span>
    @endif
  </td>
  <td>
    @forelse($student['courses'] as $course)
      {{ $course }}{{ !$loop->last ? ', ' : '' }}
    @empty
      <em>Tidak ada mata kuliah</em>
    @endforelse
  </td>
</tr>

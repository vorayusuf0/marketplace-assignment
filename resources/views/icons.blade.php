<svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" style="position:absolute;width:0;height:0;overflow:hidden"><defs>
@foreach([
'pin'=>'M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0z M15 10a3 3 0 1 1-6 0 3 3 0 0 1 6 0z',
'search'=>'M17 17l5 5 M19 10.5a8.5 8.5 0 1 1-17 0 8.5 8.5 0 1 1 17 0z',
'plus'=>'M12 5v14 M5 12h14','chevron'=>'m7 10 5 5 5-5','grid'=>'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z',
'Electronics'=>'M2 4h17v12H2z M6 20h9 M10 16v4 M16 10h6v11h-6z',
'Vehicles'=>'m3 12 3-7h12l3 7v7h-3v-2H6v2H3z M3 12h18 M6 14h2 M16 14h2',
'Furniture'=>'M5 11V7q0-4 4-4h6q4 0 4 4v4 M6 16h12 M4 20v-3q-2 0-2-3v-2a2 2 0 0 1 4 0v2h12v-2a2 2 0 0 1 4 0v2q0 3-2 3v3 M4 18h16',
'Fashion'=>'m8 3-6 4 3 5 3-2v11h8V10l3 2 3-5-6-4q-4 5-8 0z',
'Property'=>'m2 11 10-8 10 8 M5 9v12h14V9 M10 21v-7h4v7',
'Services'=>'M14 6a5 5 0 0 0-6 6l-6 6a2 2 0 0 0 4 4l7-8a6 6 0 0 0 7-8l-4 4-3-3 4-4z',
'Hobbies'=>'M9 17V5l11-2v12 M9 8l11-2 M9 17a3 3 0 1 1-6 0 3 3 0 0 1 6 0z M20 15a3 3 0 1 1-6 0 3 3 0 0 1 6 0z',
'Other'=>'M12 2l9 5v10l-9 5-9-5V7z M3 7l9 5 9-5 M12 12v10',
'sort'=>'M3 7h18 M6 12h12 M9 17h6','user'=>'M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0z M4 21a8 8 0 0 1 16 0'
] as $id=>$path)<symbol id="i-{{ $id }}" viewBox="0 0 24 24"><path d="{{ $path }}"/></symbol>@endforeach
</defs></svg>

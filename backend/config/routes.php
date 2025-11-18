<?php
return [
  // === DASHBOARD ===
  '' => 'DashboardController@index',
  'dashboard' => 'DashboardController@index',

  // === GURU ===
  'guru' => 'GuruController@index',
  'guru/tambah' => 'GuruController@tambah',
  'guru/edit' => 'GuruController@edit',
  'guru/hapus' => 'GuruController@hapus',
  'guru/detail' => 'GuruController@detail',

  // === SISWA ===
  'siswa' => 'SiswaController@index',
  'export/siswa/csv' => 'SiswaController@export_csv',
  'export/siswa/pdf' => 'SiswaController@export_pdf',
];
<?php // Pagu simulasi disimpan di tabel tambahan (dibuat otomatis).
function pagu(){q('CREATE TABLE IF NOT EXISTS pengaturan(nama VARCHAR(30) PRIMARY KEY,nilai DECIMAL(14,2))');
  $v=q("SELECT nilai FROM pengaturan WHERE nama='pagu'")->fetchColumn();return $v===false?100.0:(float)$v;}

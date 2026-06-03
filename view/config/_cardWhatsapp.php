<div class="card">
  <div class="card-header">
    <div class="card-title">
      <i class="fab fa-whatsapp" style="color:#25d366"></i> WhatsApp
    </div>
  </div>
  <div class="card-body">
    <form onsubmit="cfgFormAjax(event,'guardar-whatsapp')">
      <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">

      <div class="form-group">
        <label><i class="fas fa-globe" style="color:var(--primary)"></i> País (prefijo)</label>
        <select class="form-control filter-select" name="CodigoPaisWhatsapp" style="width:100%">
          <?php
          $paises = [
            '591' => 'Bolivia (+591)',
            '54'  => 'Argentina (+54)',
            '56'  => 'Chile (+56)',
            '57'  => 'Colombia (+57)',
            '506' => 'Costa Rica (+506)',
            '53'  => 'Cuba (+53)',
            '593' => 'Ecuador (+593)',
            '503' => 'El Salvador (+503)',
            '502' => 'Guatemala (+502)',
            '504' => 'Honduras (+504)',
            '52'  => 'México (+52)',
            '505' => 'Nicaragua (+505)',
            '507' => 'Panamá (+507)',
            '595' => 'Paraguay (+595)',
            '51'  => 'Perú (+51)',
            '1787'=> 'Puerto Rico (+1787)',
            '1809'=> 'Rep. Dominicana (+1809)',
            '598' => 'Uruguay (+598)',
            '58'  => 'Venezuela (+58)',
            '34'  => 'España (+34)',
            '1'   => 'USA / Canadá (+1)',
          ];
          $codigoActual = $cfg['CodigoPaisWhatsapp'] ?? '591';
          foreach ($paises as $cod => $label):
          ?>
            <option value="<?= $cod ?>" <?= $codigoActual === $cod ? 'selected' : '' ?>><?= $label ?></option>
          <?php endforeach; ?>
        </select>
        <small style="color:var(--text-3);font-size:11px">Se añade automáticamente a números sin código de país</small>
      </div>

      <div class="form-group">
        <label>Mensaje para cotizaciones y recibos</label>
        <textarea class="form-control" name="MensajeWhatsapp" id="cfgWaMsg"
                  rows="4"><?= htmlspecialchars($cfg['MensajeWhatsapp'] ?? '') ?></textarea>
      </div>

      <div style="background:var(--bg-2);border-radius:var(--radius);padding:10px;
                  font-size:12px;margin-bottom:12px">
        <div style="font-weight:600;margin-bottom:6px;color:var(--text-2)">
          <i class="fas fa-tag"></i> Tokens — clic para insertar:
        </div>
        <div style="display:flex;flex-wrap:wrap;gap:5px">
          <?php foreach (['{cliente}','{usuario}','{negocio}','{numero}','{total}','{vencimiento}','{fecha}'] as $token): ?>
            <span class="cfg-token" onclick="cfgInsertarToken('<?= $token ?>')"><?= $token ?></span>
          <?php endforeach; ?>
        </div>
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%">
        <i class="fas fa-save"></i> Guardar Plantilla
      </button>
    </form>
  </div>
</div>

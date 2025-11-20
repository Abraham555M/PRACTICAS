<?php
// index.php - simple frontend that calls the API
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Consulta Cliente - Reto 1</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{font-family:Arial,Helvetica,sans-serif;background:#f4f6f8;color:#222;margin:0;padding:0}
    .container{max-width:780px;margin:40px auto;background:#fff;padding:24px;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.08)}
    h1{margin-top:0;font-size:20px}
    label{display:block;margin:12px 0 6px}
    input[type=text]{width:100%;padding:10px;border:1px solid #ccd; border-radius:6px}
    button{margin-top:12px;padding:10px 16px;border:none;background:#007bff;color:#fff;border-radius:6px;cursor:pointer}
    .card{background:#fbfcfd;padding:12px;border-radius:6px;margin-top:12px;border:1px solid #eef}
    .muted{color:#666;font-size:13px}
    .error{color:#b00020}
    .row{display:flex;gap:12px;flex-wrap:wrap}
    .col{flex:1}
    pre{background:#0b0b12;color:#fff;padding:12px;border-radius:6px;overflow:auto}
  </style>
</head>
<body>
<div class="container">
  <h1>Consulta de Cliente</h1>
  <p class="muted">Ingresa un DNI para consultar datos depurados del cliente.</p>
  <label for="dni">DNI / Documento</label>
  <input id="dni" type="text" placeholder="Ej: 00004589" maxlength="12"/>
  <label for="apikey">API Key</label>
  <input id="apikey" type="text" placeholder="API Key (requerida)" value="<?php echo getenv('API_KEY') ?: ''; ?>"/>
  <button id="btn">Consultar</button>

  <div id="result" style="margin-top:18px"></div>
</div>
<script>
document.getElementById('btn').addEventListener('click', async function(){
  const dni = document.getElementById('dni').value.trim();
  const key = document.getElementById('apikey').value.trim();
  const out = document.getElementById('result');
  out.innerHTML = '<div class="card">Consultando...</div>';
  if(!dni){ out.innerHTML = '<div class="card error">Ingrese un DNI</div>'; return; }
  try{
    const res = await fetch('/api/get_cliente.php?dni=' + encodeURIComponent(dni), {
      headers: {'X-API-KEY': key}
    });
    if(res.status === 401){ out.innerHTML = '<div class="card error">Unauthorized - API key inválida</div>'; return; }
    if(res.status === 404){ out.innerHTML = '<div class="card">Cliente no encontrado</div>'; return; }
    const data = await res.json();
    if(data.error){ out.innerHTML = '<div class="card error">' + data.error + '</div>'; return; }
    // render
    let html = '<div class="card"><strong>' + (data.cliente.nombre || '') + '</strong><div class="muted">DNI: ' + data.cliente.documento + '</div></div>';
    html += '<div class="card"><h3>Datos</h3><div>Fecha Nac: ' + (data.cliente.fecha_nacimiento || '-') + '</div><div>Género: ' + (data.cliente.genero || '-') + '</div></div>';
    html += '<div class="card"><h3>Deuda</h3><div>Original: ' + (data.cliente.deuda_original.monto || 0) + ' ' + (data.cliente.deuda_original.moneda || '') + '</div><div>En soles: ' + (data.cliente.deuda_en_soles !== null ? data.cliente.deuda_en_soles : 'N/D') + '</div></div>';
    html += '<div class="card"><h3>Correos</h3>' + (data.correos.length ? '<ul>' + data.correos.map(c=>'<li>'+c+'</li>').join('') + '</ul>' : '<div class=\"muted\">Sin correos</div>') + '</div>';
    html += '<div class="card"><h3>Teléfonos</h3>' + (data.telefonos.length ? '<ul>' + data.telefonos.map(t=>'<li>'+t.telefono+' ('+t.tipo+')</li>').join('') + '</ul>' : '<div class=\"muted\">Sin teléfonos</div>') + '</div>';
    out.innerHTML = html;
  } catch (e){
    out.innerHTML = '<div class="card error">Error en la solicitud</div>';
    console.error(e);
  }
});
</script>
</body>
</html>

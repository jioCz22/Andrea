<?php
session_start();

$PASSWORD = "mayela123";
$error = "";

// Cerrar sesión
if (isset($_GET["salir"])) {
    session_unset();
    session_destroy();
    header("Location: " . strtok($_SERVER["REQUEST_URI"], "?"));
    exit;
}

// Iniciar sesión
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["password"])) {
    if (hash_equals($PASSWORD, $_POST["password"])) {
        session_regenerate_id(true);
        $_SESSION["acceso"] = true;
        header("Location: " . $_SERVER["REQUEST_URI"]);
        exit;
    } else {
        $error = "Contraseña incorrecta";
    }
}

$autenticado = !empty($_SESSION["acceso"]);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Fórmulas de Física</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>
<div class="ciudad" aria-hidden="true">
  <span class="edificio"></span>
  <span class="edificio"></span>
  <span class="edificio"></span>
  <span class="edificio"></span>
  <span class="edificio"></span>
  <span class="edificio"></span>
  <span class="edificio"></span>
  <span class="edificio"></span>
</div>
<div class="wrap">

<?php if (!$autenticado): ?>

  <div class="card login">
    <h1>🔒 Acceso</h1>
    <p class="sub">Ingresa la contraseña para ver las fórmulas de física.</p>
    <form method="post" autocomplete="off">
      <label for="password">Contraseña</label>
      <input type="password" id="password" name="password" required autofocus>
      <button type="submit">Entrar</button>
      <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    </form>
  </div>

<?php else: ?>

  <div class="card top">
    <div>
      <h1>Fórmulas de Física</h1>
      <p class="sub">Fórmulas fundamentales con calculadora.</p>
    </div>
    <a class="btn" href="?salir=1">Cerrar sesión</a>
  </div>

  <!-- 1. Máquinas simples (VMI, VMR, eficiencia) -->
  <div class="card">
    <h2>1. Máquinas simples</h2>
    <div class="formula">VMI = L / h</div>
    <div class="formula">VMR = W / Fe</div>
    <div class="formula">e = VMR / VMI</div>
    <ul>
      <li><b>VMI</b>: ventaja mecánica ideal</li>
      <li><b>VMR</b>: ventaja mecánica real</li>
      <li><b>L</b>: longitud (m)</li>
      <li><b>h</b>: altura (m)</li>
      <li><b>W</b>: peso o resistencia (N)</li>
      <li><b>Fe</b>: fuerza de esfuerzo (N)</li>
      <li><b>e</b>: eficiencia</li>
    </ul>
    <label for="l1">Longitud, L (m)</label>
    <input type="number" id="l1" step="any" placeholder="Ej. 5">
    <label for="h1">Altura, h (m)</label>
    <input type="number" id="h1" step="any" placeholder="Ej. 1">
    <label for="w1">Peso o resistencia, W (N)</label>
    <input type="number" id="w1" step="any" placeholder="Ej. 500">
    <label for="fe1">Fuerza de esfuerzo, Fe (N)</label>
    <input type="number" id="fe1" step="any" placeholder="Ej. 125">
    <button type="button" onclick="calcMS1()">Calcular VMI, VMR y e</button>
    <div class="result" id="resMS1"></div>
  </div>

  <!-- 2. Impulso y cantidad de movimiento (variación) -->
  <div class="card">
    <h2>2. Impulso y cantidad de movimiento</h2>
    <div class="formula">I = ΔP</div>
    <div class="formula">J = m · (v<sub>f</sub> − v<sub>i</sub>)</div>
    <div class="formula">ΔP = m · (v<sub>f</sub> − v<sub>i</sub>)</div>
    <ul>
      <li><b>I, J</b>: impulso (N·s)</li>
      <li><b>ΔP</b>: cambio en la cantidad de movimiento (kg·m/s)</li>
      <li><b>m</b>: masa (kg)</li>
      <li><b>v<sub>f</sub></b>: velocidad final (m/s)</li>
      <li><b>v<sub>i</sub></b>: velocidad inicial (m/s)</li>
    </ul>
    <label for="m2i">Masa (kg)</label>
    <input type="number" id="m2i" step="any" placeholder="Ej. 2">
    <label for="vi2i">Velocidad inicial (m/s)</label>
    <input type="number" id="vi2i" step="any" placeholder="Ej. 3">
    <label for="vf2i">Velocidad final (m/s)</label>
    <input type="number" id="vf2i" step="any" placeholder="Ej. 9">
    <button type="button" onclick="calcImpVar()">Calcular impulso</button>
    <div class="result" id="resImpVar"></div>
  </div>

  <!-- 3. Máquinas simples (VMI y VMR con fuerzas) -->
  <div class="card">
    <h2>3. Máquinas simples (VMI y VMR)</h2>
    <div class="formula">VMI = S<sub>i</sub> / S<sub>o</sub></div>
    <div class="formula">VMR = F<sub>o</sub> / F<sub>i</sub></div>
    <ul>
      <li><b>VMI</b>: ventaja mecánica ideal</li>
      <li><b>VMR</b>: ventaja mecánica real</li>
      <li><b>S<sub>i</sub></b>: distancia de entrada (m)</li>
      <li><b>S<sub>o</sub></b>: distancia de salida (m)</li>
      <li><b>F<sub>o</sub></b>: fuerza de salida (N)</li>
      <li><b>F<sub>i</sub></b>: fuerza de entrada (N)</li>
    </ul>
    <label for="si3">Distancia de entrada, S<sub>i</sub> (m)</label>
    <input type="number" id="si3" step="any" placeholder="Ej. 4">
    <label for="so3">Distancia de salida, S<sub>o</sub> (m)</label>
    <input type="number" id="so3" step="any" placeholder="Ej. 1">
    <label for="fo3">Fuerza de salida, F<sub>o</sub> (N)</label>
    <input type="number" id="fo3" step="any" placeholder="Ej. 300">
    <label for="fi3">Fuerza de entrada, F<sub>i</sub> (N)</label>
    <input type="number" id="fi3" step="any" placeholder="Ej. 100">
    <button type="button" onclick="calcMS3()">Calcular VMI y VMR</button>
    <div class="result" id="resMS3"></div>
  </div>

  <!-- 4. Máquinas simples (eficiencia y potencia) -->
  <div class="card">
    <h2>4. Máquinas simples (eficiencia y potencia)</h2>
    <div class="formula">e = (T<sub>s</sub> / T<sub>e</sub>) × 100%</div>
    <div class="formula">P = Trabajo / t</div>
    <div class="formula">e = P<sub>s</sub> / P<sub>e</sub></div>
    <div class="formula">P<sub>o</sub> = F · h / t = m · g · h / t</div>
    <ul>
      <li><b>e</b>: eficiencia</li>
      <li><b>T<sub>s</sub></b>: trabajo de salida (J)</li>
      <li><b>T<sub>e</sub></b>: trabajo de entrada (J)</li>
      <li><b>P</b>: potencia (W)</li>
      <li><b>P<sub>s</sub>, P<sub>e</sub></b>: potencia de salida y de entrada (W)</li>
      <li><b>m</b>: masa (kg)</li>
      <li><b>g</b>: gravedad (9.8 m/s²)</li>
      <li><b>h</b>: altura (m)</li>
      <li><b>t</b>: tiempo (s)</li>
    </ul>
    <label for="ts4">Trabajo de salida, T<sub>s</sub> (J)</label>
    <input type="number" id="ts4" step="any" placeholder="Ej. 400">
    <label for="te4">Trabajo de entrada, T<sub>e</sub> (J)</label>
    <input type="number" id="te4" step="any" placeholder="Ej. 500">
    <label for="tr4">Trabajo (J)</label>
    <input type="number" id="tr4" step="any" placeholder="Ej. 600">
    <label for="tt4">Tiempo, t (s)</label>
    <input type="number" id="tt4" step="any" placeholder="Ej. 10">
    <label for="ps4">Potencia de salida, P<sub>s</sub> (W)</label>
    <input type="number" id="ps4" step="any" placeholder="Ej. 80">
    <label for="pe4">Potencia de entrada, P<sub>e</sub> (W)</label>
    <input type="number" id="pe4" step="any" placeholder="Ej. 100">
    <label for="m4">Masa (kg)</label>
    <input type="number" id="m4" step="any" placeholder="Ej. 20">
    <label for="h4">Altura, h (m)</label>
    <input type="number" id="h4" step="any" placeholder="Ej. 3">
    <button type="button" onclick="calcMS4()">Calcular</button>
    <div class="result" id="resMS4"></div>
  </div>

  <!-- 5. Aceleración centrípeta -->
  <div class="card">
    <h2>5. Aceleración centrípeta</h2>
    <div class="formula">a<sub>c</sub> = v² / r</div>
    <div class="formula">a<sub>c</sub> = ω² · r</div>
    <ul>
      <li><b>a<sub>c</sub></b>: aceleración centrípeta (m/s²)</li>
      <li><b>v</b>: velocidad tangencial (m/s)</li>
      <li><b>ω</b>: velocidad angular (rad/s)</li>
      <li><b>r</b>: radio (m)</li>
    </ul>
    <label for="v5">Velocidad, v (m/s)</label>
    <input type="number" id="v5" step="any" placeholder="Ej. 10">
    <label for="w5">Velocidad angular, ω (rad/s)</label>
    <input type="number" id="w5" step="any" placeholder="Ej. 2">
    <label for="r5">Radio, r (m)</label>
    <input type="number" id="r5" step="any" placeholder="Ej. 5">
    <button type="button" onclick="calcAc()">Calcular aceleración centrípeta</button>
    <div class="result" id="resAc"></div>
  </div>

  <!-- 6. Radián -->
  <div class="card">
    <h2>6. Radián</h2>
    <div class="formula">Rad = Grados · (π / 180)</div>
    <div class="formula">Grados = Rad · (180 / π)</div>
    <div class="formula">Grados = rev · 360°</div>
    <div class="formula">Rev = Grados / 360°</div>
    <ul>
      <li><b>Rad</b>: ángulo en radianes</li>
      <li><b>Grados</b>: ángulo en grados</li>
      <li><b>rev</b>: revoluciones</li>
    </ul>
    <label for="gr6">Grados</label>
    <input type="number" id="gr6" step="any" placeholder="Ej. 90">
    <label for="rad6">Radianes</label>
    <input type="number" id="rad6" step="any" placeholder="Ej. 1.57">
    <label for="rev6">Revoluciones</label>
    <input type="number" id="rev6" step="any" placeholder="Ej. 2">
    <button type="button" onclick="calcRad()">Convertir</button>
    <div class="result" id="resRad"></div>
  </div>

  <!-- 7. Momento angular -->
  <div class="card">
    <h2>7. Momento angular</h2>
    <div class="formula">L = I · ω</div>
    <ul>
      <li><b>L</b>: momento angular (kg·m²/s)</li>
      <li><b>I</b>: momento de inercia (kg·m²)</li>
      <li><b>ω</b>: velocidad angular (rad/s)</li>
    </ul>
    <label for="i7">Momento de inercia, I (kg·m²)</label>
    <input type="number" id="i7" step="any" placeholder="Ej. 3">
    <label for="w7">Velocidad angular, ω (rad/s)</label>
    <input type="number" id="w7" step="any" placeholder="Ej. 4">
    <button type="button" onclick="calcL()">Calcular momento angular</button>
    <div class="result" id="resL"></div>
  </div>

  <!-- 8. Equilibrio -->
  <div class="card">
    <h2>8. Equilibrio</h2>
    <div class="formula">M = F · d</div>
    <div class="formula">M = F · d · sen θ</div>
    <div class="formula">F<sub>1</sub> · d<sub>1</sub> = F<sub>2</sub> · d<sub>2</sub></div>
    <ul>
      <li><b>M</b>: momento o torque (N·m)</li>
      <li><b>F</b>: fuerza (N)</li>
      <li><b>d</b>: distancia al punto de giro (m)</li>
      <li><b>θ</b>: ángulo entre la fuerza y la distancia (°)</li>
    </ul>
    <label for="f8">Fuerza, F (N)</label>
    <input type="number" id="f8" step="any" placeholder="Ej. 50">
    <label for="d8">Distancia, d (m)</label>
    <input type="number" id="d8" step="any" placeholder="Ej. 2">
    <label for="th8">Ángulo, θ (°) — opcional</label>
    <input type="number" id="th8" step="any" placeholder="Ej. 30">
    <button type="button" onclick="calcM()">Calcular momento</button>
    <div class="result" id="resM"></div>
    <p class="sub">Equilibrio: calcula F₂ con F₁, d₁ y d₂.</p>
    <label for="f18">Fuerza 1, F₁ (N)</label>
    <input type="number" id="f18" step="any" placeholder="Ej. 40">
    <label for="d18">Distancia 1, d₁ (m)</label>
    <input type="number" id="d18" step="any" placeholder="Ej. 3">
    <label for="d28">Distancia 2, d₂ (m)</label>
    <input type="number" id="d28" step="any" placeholder="Ej. 2">
    <button type="button" onclick="calcEq()">Calcular F₂</button>
    <div class="result" id="resEq"></div>
  </div>

  <!-- 9. Ley de la conservación de la cantidad de movimiento -->
  <div class="card">
    <h2>9. Ley de la conservación de la cantidad de movimiento</h2>
    <div class="formula">e = (v₁ − v₂) / (u₁ − u₂)</div>
    <div class="formula">e = √(h₂ / h₁)</div>
    <div class="formula">m₁·u₁ + m₂·u₂ = m₁·v₁ + m₂·v₂</div>
    <ul>
      <li><b>e</b>: coeficiente de restitución</li>
      <li><b>m₁, m₂</b>: masas de los cuerpos (kg)</li>
      <li><b>u₁, u₂</b>: velocidades antes del choque (m/s)</li>
      <li><b>v₁, v₂</b>: velocidades después del choque (m/s)</li>
      <li><b>h₁, h₂</b>: altura inicial y altura de rebote (m)</li>
    </ul>
    <p class="sub">Coeficiente de restitución con velocidades:</p>
    <label for="u19">Velocidad inicial 1, u₁ (m/s)</label>
    <input type="number" id="u19" step="any" placeholder="Ej. 6">
    <label for="u29">Velocidad inicial 2, u₂ (m/s)</label>
    <input type="number" id="u29" step="any" placeholder="Ej. 0">
    <label for="v19">Velocidad final 1, v₁ (m/s)</label>
    <input type="number" id="v19" step="any" placeholder="Ej. 1">
    <label for="v29">Velocidad final 2, v₂ (m/s)</label>
    <input type="number" id="v29" step="any" placeholder="Ej. 4">
    <button type="button" onclick="calcERest()">Calcular e</button>
    <div class="result" id="resERest"></div>
    <p class="sub">Coeficiente de restitución con alturas:</p>
    <label for="h19">Altura inicial, h₁ (m)</label>
    <input type="number" id="h19" step="any" placeholder="Ej. 2">
    <label for="h29">Altura de rebote, h₂ (m)</label>
    <input type="number" id="h29" step="any" placeholder="Ej. 1.28">
    <button type="button" onclick="calcEAlt()">Calcular e</button>
    <div class="result" id="resEAlt"></div>
    <p class="sub">Conservación: calcula la velocidad final del cuerpo 2 (v₂) con los demás datos.</p>
    <label for="m1c">Masa 1 (kg)</label>
    <input type="number" id="m1c" step="any" placeholder="Ej. 2">
    <label for="u1c">Velocidad inicial 1, u₁ (m/s)</label>
    <input type="number" id="u1c" step="any" placeholder="Ej. 5">
    <label for="m2c">Masa 2 (kg)</label>
    <input type="number" id="m2c" step="any" placeholder="Ej. 3">
    <label for="u2c">Velocidad inicial 2, u₂ (m/s)</label>
    <input type="number" id="u2c" step="any" placeholder="Ej. 0">
    <label for="v1c">Velocidad final 1, v₁ (m/s)</label>
    <input type="number" id="v1c" step="any" placeholder="Ej. 1">
    <button type="button" onclick="calcCons()">Calcular v₂</button>
    <div class="result" id="resCons"></div>
  </div>

  <!-- 10. Impulso y cantidad de movimiento (Ft = mv) -->
  <div class="card">
    <h2>10. Impulso y cantidad de movimiento</h2>
    <div class="formula">I = F · t</div>
    <div class="formula">p = m · v</div>
    <div class="formula">F · t = m · v</div>
    <ul>
      <li><b>I</b>: impulso (N·s)</li>
      <li><b>p</b>: cantidad de movimiento (kg·m/s)</li>
      <li><b>F</b>: fuerza (N)</li>
      <li><b>t</b>: tiempo (s)</li>
      <li><b>m</b>: masa (kg)</li>
      <li><b>v</b>: velocidad (m/s)</li>
    </ul>
    <label for="f10">Fuerza, F (N)</label>
    <input type="number" id="f10" step="any" placeholder="Ej. 20">
    <label for="t10">Tiempo, t (s)</label>
    <input type="number" id="t10" step="any" placeholder="Ej. 3">
    <button type="button" onclick="calcI()">Calcular impulso</button>
    <div class="result" id="resI"></div>
    <label for="m10">Masa, m (kg)</label>
    <input type="number" id="m10" step="any" placeholder="Ej. 5">
    <label for="v10">Velocidad, v (m/s)</label>
    <input type="number" id="v10" step="any" placeholder="Ej. 4">
    <button type="button" onclick="calcP()">Calcular cantidad de movimiento</button>
    <div class="result" id="resP"></div>
  </div>

  <!-- 11. Fuerzas -->
  <div class="card">
    <h2>11. Fuerzas</h2>
    <div class="formula">F<sub>x</sub> = F · cos θ</div>
    <div class="formula">F<sub>y</sub> = F · sen θ</div>
    <div class="formula">θ = tan<sup>−1</sup>(ΣF<sub>y</sub> / ΣF<sub>x</sub>)</div>
    <div class="formula">F<sub>r</sub> = √((ΣF<sub>x</sub>)² + (ΣF<sub>y</sub>)²)</div>
    <ul>
      <li><b>F<sub>x</sub>, F<sub>y</sub></b>: componentes de la fuerza (N)</li>
      <li><b>F</b>: fuerza (N)</li>
      <li><b>θ</b>: ángulo (°)</li>
      <li><b>ΣF<sub>x</sub>, ΣF<sub>y</sub></b>: suma de componentes en x y en y (N)</li>
      <li><b>F<sub>r</sub></b>: fuerza resultante (N)</li>
    </ul>
    <label for="f11">Fuerza, F (N)</label>
    <input type="number" id="f11" step="any" placeholder="Ej. 100">
    <label for="th11">Ángulo, θ (°)</label>
    <input type="number" id="th11" step="any" placeholder="Ej. 30">
    <button type="button" onclick="calcComp()">Calcular F<sub>x</sub> y F<sub>y</sub></button>
    <div class="result" id="resComp"></div>
    <label for="sfx">Suma de fuerzas en x, ΣF<sub>x</sub> (N)</label>
    <input type="number" id="sfx" step="any" placeholder="Ej. 30">
    <label for="sfy">Suma de fuerzas en y, ΣF<sub>y</sub> (N)</label>
    <input type="number" id="sfy" step="any" placeholder="Ej. 40">
    <button type="button" onclick="calcRes()">Calcular θ y F<sub>r</sub></button>
    <div class="result" id="resRes"></div>
  </div>

  <script>
    const g = id => parseFloat(document.getElementById(id).value);
    const out = (id, txt) => { document.getElementById(id).textContent = txt; };
    const bad = (id, msg) => out(id, msg || "Ingresa valores válidos.");
    const f2 = n => n.toFixed(2);

    // 1. Máquinas simples
    function calcMS1() {
      const L = g("l1"), h = g("h1"), W = g("w1"), Fe = g("fe1");
      if ([L, h, W, Fe].some(isNaN) || h === 0 || Fe === 0) { bad("resMS1", "Ingresa valores válidos (h ≠ 0, Fe ≠ 0)."); return; }
      const vmi = L / h, vmr = W / Fe;
      out("resMS1", "VMI = " + f2(vmi) + "  |  VMR = " + f2(vmr) + "  |  e = " + f2(vmr / vmi) + " (" + f2(vmr / vmi * 100) + " %)");
    }

    // 2. Impulso y variación de la cantidad de movimiento
    function calcImpVar() {
      const m = g("m2i"), vi = g("vi2i"), vf = g("vf2i");
      if ([m, vi, vf].some(isNaN)) { bad("resImpVar"); return; }
      const dp = m * (vf - vi);
      out("resImpVar", "J = I = ΔP = " + f2(dp) + " N·s (kg·m/s)");
    }

    // 3. Máquinas simples (VMI y VMR)
    function calcMS3() {
      const si = g("si3"), so = g("so3"), fo = g("fo3"), fi = g("fi3");
      if ([si, so, fo, fi].some(isNaN) || so === 0 || fi === 0) { bad("resMS3", "Ingresa valores válidos (S\u2092 ≠ 0, F\u1d62 ≠ 0)."); return; }
      out("resMS3", "VMI = " + f2(si / so) + "  |  VMR = " + f2(fo / fi));
    }

    // 4. Máquinas simples (eficiencia y potencia)
    function calcMS4() {
      const ts = g("ts4"), te = g("te4"), tr = g("tr4"), t = g("tt4"),
            ps = g("ps4"), pe = g("pe4"), m = g("m4"), h = g("h4");
      const partes = [];
      if (!isNaN(ts) && !isNaN(te) && te !== 0) partes.push("e = " + f2(ts / te * 100) + " %");
      if (!isNaN(tr) && !isNaN(t) && t !== 0) partes.push("P = " + f2(tr / t) + " W");
      if (!isNaN(ps) && !isNaN(pe) && pe !== 0) partes.push("e = Ps/Pe = " + f2(ps / pe));
      if (!isNaN(m) && !isNaN(h) && !isNaN(t) && t !== 0) partes.push("Po = " + f2(m * 9.8 * h / t) + " W");
      if (partes.length === 0) { bad("resMS4", "Completa al menos un grupo de datos (t ≠ 0, Te ≠ 0, Pe ≠ 0)."); return; }
      out("resMS4", partes.join("  |  "));
    }

    // 5. Aceleración centrípeta
    function calcAc() {
      const v = g("v5"), w = g("w5"), r = g("r5");
      if (isNaN(r) || r === 0) { bad("resAc", "Ingresa un radio válido (r ≠ 0)."); return; }
      const partes = [];
      if (!isNaN(v)) partes.push("ac = v²/r = " + f2(v * v / r) + " m/s²");
      if (!isNaN(w)) partes.push("ac = ω²·r = " + f2(w * w * r) + " m/s²");
      if (partes.length === 0) { bad("resAc", "Ingresa v o ω junto con el radio."); return; }
      out("resAc", partes.join("  |  "));
    }

    // 6. Radián
    function calcRad() {
      const gr = g("gr6"), rad = g("rad6"), rev = g("rev6");
      const partes = [];
      if (!isNaN(gr)) partes.push(f2(gr) + "° = " + (gr * Math.PI / 180).toFixed(4) + " rad = " + (gr / 360).toFixed(4) + " rev");
      if (!isNaN(rad)) partes.push(f2(rad) + " rad = " + (rad * 180 / Math.PI).toFixed(2) + "°");
      if (!isNaN(rev)) partes.push(f2(rev) + " rev = " + (rev * 360).toFixed(2) + "°");
      if (partes.length === 0) { bad("resRad", "Ingresa grados, radianes o revoluciones."); return; }
      out("resRad", partes.join("  |  "));
    }

    // 7. Momento angular
    function calcL() {
      const I = g("i7"), w = g("w7");
      if (isNaN(I) || isNaN(w)) { bad("resL"); return; }
      out("resL", "L = " + f2(I * w) + " kg·m²/s");
    }

    // 8. Equilibrio
    function calcM() {
      const F = g("f8"), d = g("d8"), th = g("th8");
      if (isNaN(F) || isNaN(d)) { bad("resM"); return; }
      if (isNaN(th)) {
        out("resM", "M = " + f2(F * d) + " N·m");
      } else {
        out("resM", "M = " + f2(F * d * Math.sin(th * Math.PI / 180)) + " N·m");
      }
    }
    function calcEq() {
      const F1 = g("f18"), d1 = g("d18"), d2 = g("d28");
      if ([F1, d1, d2].some(isNaN) || d2 === 0) { bad("resEq", "Ingresa valores válidos (d₂ ≠ 0)."); return; }
      out("resEq", "F₂ = " + f2(F1 * d1 / d2) + " N");
    }

    // 9. Conservación de la cantidad de movimiento
    function calcERest() {
      const u1 = g("u19"), u2 = g("u29"), v1 = g("v19"), v2 = g("v29");
      if ([u1, u2, v1, v2].some(isNaN) || u1 === u2) { bad("resERest", "Ingresa valores válidos (u₁ ≠ u₂)."); return; }
      out("resERest", "e = " + f2((v1 - v2) / (u1 - u2)));
    }
    function calcEAlt() {
      const h1 = g("h19"), h2 = g("h29");
      if (isNaN(h1) || isNaN(h2) || h1 <= 0 || h2 < 0) { bad("resEAlt", "Ingresa valores válidos (h₁ > 0, h₂ ≥ 0)."); return; }
      out("resEAlt", "e = " + f2(Math.sqrt(h2 / h1)));
    }
    function calcCons() {
      const m1 = g("m1c"), u1 = g("u1c"), m2 = g("m2c"), u2 = g("u2c"), v1 = g("v1c");
      if ([m1, u1, m2, u2, v1].some(isNaN) || m2 === 0) { bad("resCons", "Ingresa valores válidos (m₂ ≠ 0)."); return; }
      const v2 = (m1 * u1 + m2 * u2 - m1 * v1) / m2;
      out("resCons", "v₂ = " + f2(v2) + " m/s");
    }

    // 10. Impulso y cantidad de movimiento
    function calcI() {
      const F = g("f10"), t = g("t10");
      if (isNaN(F) || isNaN(t)) { bad("resI"); return; }
      out("resI", "I = " + f2(F * t) + " N·s");
    }
    function calcP() {
      const m = g("m10"), v = g("v10");
      if (isNaN(m) || isNaN(v)) { bad("resP"); return; }
      out("resP", "p = " + f2(m * v) + " kg·m/s");
    }

    // 11. Fuerzas
    function calcComp() {
      const F = g("f11"), th = g("th11");
      if (isNaN(F) || isNaN(th)) { bad("resComp"); return; }
      const rad = th * Math.PI / 180;
      out("resComp", "Fx = " + f2(F * Math.cos(rad)) + " N  |  Fy = " + f2(F * Math.sin(rad)) + " N");
    }
    function calcRes() {
      const sx = g("sfx"), sy = g("sfy");
      if (isNaN(sx) || isNaN(sy)) { bad("resRes"); return; }
      const th = Math.atan2(sy, sx) * 180 / Math.PI;
      const fr = Math.sqrt(sx * sx + sy * sy);
      out("resRes", "θ = " + f2(th) + "°  |  Fr = " + f2(fr) + " N");
    }
  </script>

<?php endif; ?>

</div>
</body>
</html>

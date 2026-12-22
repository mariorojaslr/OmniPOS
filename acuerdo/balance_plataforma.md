# 📋 Balance Maestro de Funcionalidades y Acuerdos — Plataforma Independiente de Salud y Clínicas

**Última actualización:** 02/12/2026  
**Propietario (Owner Supremo):** Mario Rojas (`mario.rojas.coach@gmail.com`)  
**Aclaración de Producto Independiente:** Este software (`poolhub` / desplegado provisoriamente en `omnipos.gentepiola.net`, pendiente de cambio de nombre comercial definitivo) nació tomando estructura base para ahorrar tiempo, pero es un **producto 100% independiente exclusivo para Clínicas, Sanatorios, Centros de Salud, Spas y Consultorios Médicos Particulares**, totalmente separado del sistema comercial MultiPOS en producción.  
**Propósito:** Registro vivo y obligatorio dentro de `acuerdo/` con todas las funcionalidades activas, reglas comerciales y módulos construidos para contrastar antes de cada cambio y garantizar que nunca se pierda ni se omita nada.

---

## 1. Arquitectura Multiempresa y Aislamiento Estricto
- **Aislamiento total por `empresa_id`:** Cada clínica, consultorio, policlínica o sanatorio opera en su propia burbuja de datos (usuarios, pacientes, turnos, historias clínicas, estudios, obras sociales, configuración visual).
- **Puerta de acceso exclusiva marca blanca (`/clinica/{slug}`):** Muestra el logo, nombre y colores de esa clínica y bloquea el ingreso a cualquier usuario que pertenezca a otra institución (salvo visión omnisciente del Owner).
- **Edición completa desde Panel Owner:** Carga directa de Logo, Slug único, Código Corto de TV, Colores institucionales, Plan acotado y Switches de módulos (Odontograma, Internación, HCE, Turnos, Terminología).
- **Visión omnisciente del Owner ("Entrar como usuario")** y restauración protegida del acceso Owner de Mario Rojas.

## 2. Especialidades Médicas, Consultorios, Recetas, Coseguros e Interdisciplina
- **Estación profesional dedicada al iniciar sesión (`empresa/usuario/dashboard`):**
  - **Odontólogo:** ve su estación dental, pacientes de hoy, llamado al Smart TV, botón directo a Odontograma FDI / Consulta e Historias Clínicas.
  - **Médico Clínico / Especialistas:** ven su consultorio, turnos de hoy, llamado al Smart TV y evolución clínica filtrada a su especialidad.
  - **Recepción:** ve la agenda completa del día, Hub de Recepción, alta de pacientes, agendamiento de turnos, cobro de coseguros y Monitor TV.
- **Receta Médica Oficial Imprimible (`/empresa/medical_records/{id}/receta`):**
  - Formato oficial listo para imprimir/PDF con logo de la clínica, datos del paciente y obra social, medicamentos diferenciados (Permanentes/Crónicos vs Temporales por X días), indicaciones (sin notas privadas) y firma del médico.
- **Cobro de Coseguros / Checkout de Turnos (`/empresa/turnos/{turno}/checkout`):**
  - Habilitado para administradores y recepcionistas con permiso `can_sell`, precargando automáticamente el paciente y el monto de la práctica/coseguro en caja.
- **Módulo Independiente de Farmacia Interna (`mod_farmacia`, 100% switchable por el Owner):**
  - Apagado por defecto: las clínicas que no lo contratan NO ven la opción en el menú lateral ni pueden acceder por URL (403).
  - Encendido desde Panel Owner: habilita el ícono y submenú propio **`💊 Farmacia`** con Panel de Recetas Médicas del Día, Caja/Despacho de Farmacia, Stock de Medicamentos, Alertas de reposición y Droguerías.
- **Especialidad y Consultorio por profesional (`users.especialidad_clinica`, `users.consultorio`):**
  - Al dar de alta o editar un profesional se define su especialidad (`Clínica Médica General`, `Odontología`, `Cardiología`, `Kinesiología`, `Ginecología`, `Pediatría`, `Traumatología`, `Multi-especialidad`) y su consultorio/box físico.
  - La pantalla de consulta (`medical_records/create`) se filtra automáticamente para cada especialista:
    - **Clínico:** Signos Vitales (alertas cromáticas), Receta / Medicamentos y Laboratorio.
    - **Odontólogo:** Odontograma Interactivo FDI acumulado + Receta / Medicamentos.
    - **Cardiólogo:** Riesgo Cardiovascular, NYHA, ECG, FEVI + Signos Vitales + Receta + Laboratorio.
    - **Kinesiólogo:** Escala de dolor EVA, Rango Articular ROM, Plan Kinésico + Signos Vitales.
- **Botones interdisciplinarios bajo demanda (solo lectura):**
  - Solo aparecen si el paciente tuvo actividad real en otra especialidad (`🩺 Actividad Clínica Médica`, `🦷 Actividad Odontología`, `🫀 Actividad Cardiología`, `🏃 Actividad Kinesiología`).
  - No recargan la pantalla si no se necesitan ni permiten alterar registros ajenos.
- **Perfil Farmacológico Unificado (Crónica vs Temporal):**
  - Diferencia fármacos permanentes/crónicos de tratamientos temporales con duración en días y cálculo automático de "En curso" vs "Tratamiento Finalizado".
  - Muestra autoría del médico prescriptor en todos los medicamentos.
- **Próximo turno desde consulta:** Médico o asistente pueden agendar el próximo turno con autoría visible (`🩺 Agendado por Médico` vs `📋 Agendado por Asistente/Recepción`).
- **Inteligencia Artificial Clínica y Operativa (Asistencia Integral):**
  - **Ayuda-memoria en vivo de rangos normales (`✓`, `▲`, `▼`):** Debajo de cada parámetro de Signos Vitales (TA, Glucemia, FC, SpO₂, T°), Laboratorio completo (15 marcadores + parámetros libres) y Cardiología (FEVI) se muestra discretamente el rango de referencia normal y flechas automáticas al escribir.
  - **Lectura de Estudios de Laboratorio con IA:** Archiva el estudio (PDF/foto) en el servidor especial de datos pesados, extrae valores automáticamente, los valida contra rangos normales y los integra a la Interconsulta IA.
  - **Dictado por Voz + Redacción de Informe Médico Formal con IA:** Permite al médico dictar en voz alta y transformar su borrador en un informe con terminología clínica profesional.
  - **Receta Médica Electrónica con Código QR Antifalsificación (`/verificar-receta/{id}/{hash}`):** Validación pública desde cualquier farmacia o celular sin exponer notas privadas.
  - **Facturas de Compra IA en Farmacia (`/empresa/sector-ia/facturas-compra`):** Detecta proveedor nuevo/existente y cruza medicamentos respetando la fórmula histórica de margen de cada producto para revisar y grabar en stock en 1 clic.
  - **Listas de Precios por Lotes IA (`/empresa/sector-ia/listas-precios`):** Procesamiento progresivo por bloques de 250 / 500 / 1.000 artículos para listas masivas (16.000+ ítems) respetando márgenes históricos sin trabar el servidor.
  - **Migración de padrones de pacientes y escaneo visual de odontogramas antiguos.**
- **Odontólogo de prueba configurado en MedPlus:** `Dr. José Dientito` (`dientito@medplus.com` / `123456`), `especialidad_clinica = odontologia`, menú lateral limpio con acceso directo al Odontograma FDI.
- **Equipo Completo de Especialistas Demo en MedPlus (clave `123456`):** `clinico.demo@medplus.com`, `odontologo.demo@medplus.com`, `kinesiologo.demo@medplus.com`, `traumatologo.demo@medplus.com`, `cardiologo.demo@medplus.com` y `recepcion.demo@medplus.com`.
- **Switch de Perspectiva Clínica en Vivo (exclusivo Owner / Director de Clínica):** Selector en la barra superior (`👁️ Vista:`) que permite auditar al instante cualquier pantalla exactamente como la ve un Médico Clínico, Odontólogo, Traumatólogo, Kinesiólogo, Cardiólogo, Recepcionista o Dirección sin salir ni cambiar de usuario.
- **Historia Clínica orientada por especialidad + Carátulas Visuales Interactivas por Rama:**
  - **Clínica Médica:** Resumen superior de Últimos Signos Vitales (Presión Arterial, Glucemia, FC, SpO₂, Temp, Peso), Curva Clínica, Laboratorio y Recetas.
  - **Odontología:** Odontograma Integral Acumulado FDI (5 caras por pieza) + Recetas.
  - **Kinesiología y Rehabilitación:** Mapa Corporal Anatómico Interactivo SVG (Frente y Dorso / Body Chart), KPIs de dolor EVA, progreso de sesiones, Escala de Fuerza Daniels, Agentes Físicos y Curva de Evolución del Dolor (EVA 0–10).
  - **Traumatología y Ortopedia:** Mapa Osteoarticular / Esquelético Interactivo SVG (Fractura, Esguince/Desgarro, Luxación, Prótesis/Cirugía, Consolidado), Lateralidad, Mecanismo, Inmovilización/Órtesis y Hallazgos de Imágenes (Rx/RMN/TAC).
  - **Cardiología:** Carátula Cardiovascular con Gauge Visual SVG de FEVI (%), Monitor visual de Ritmo ECG/QTc, Riesgo Cardiovascular, Clase Funcional NYHA, Síntomas Cardinales, Presión Arterial, Frecuencia Cardíaca y curva de Presión Arterial.
- **Buscador Libre de Pacientes sin Turno:** Desde la estación del médico se puede buscar a cualquier paciente por nombre o DNI para revisar tranquilo su Historia Clínica fuera de agenda o iniciar una atención espontánea.
- **Hub de Recepción Profundo:** Digitalización de estudios con Tipo de Estudio y Nota tanto para turnos del día como para pacientes **sin turno**, conexión automática de esos estudios a la Historia Clínica y pantalla de consulta del médico, Notas de Admisión, Cobro de Coseguro directo y **Bitácora Diaria de Movimientos de Recepción**.
- **Alta Completa de Nueva Clínica desde Panel Owner:** Carga directa de Logo (con vista previa), Slug único, Código Smart TV, 3 colores institucionales, Contraseña inicial, Plan y todos los switches de módulos en un solo paso, más tarjeta de credenciales copiables para WhatsApp al crear/resetear médicos.

## 3. Monitor Smart TV de Sala de Espera
- **URLs cortas, libres y sin restricciones por pulgadas:**
  - Demo: `/demo`, `/demo32`, `/demo40`, `/demo42`, `/demo50`, `/demo55`.
  - Por clínica (código corto único sin mezclas): `/tv/{codigo}`, `/tv/{codigo}32`, `/tv/{codigo}40`, `/tv/{codigo}50`, `/tv/{codigo}55`.
- **Calibración por pulgadas (32" por defecto, 40"/43", 50", 55"+)** configurable por clínica y conmutable en vivo desde el propio televisor.
- **Fader automático de audio (Audio Ducking):** Atenúa la música/video ambiental al anunciar un llamado por voz y vuelve a subir suavemente al terminar.

## 4. Planes Comerciales Acotados (CERO "Ilimitado", CERO menciones a proveedores internos)
- En toda comunicación visible al cliente se usa **"Servidor especial de datos pesados (archivos, imágenes, estudios y videos)"** (nunca nombres de proveedores internos).
- **4 Planes activos prorrateados (mínimo $60,000/mes) con Smart TVs editables desde Panel Owner:**
  1. **Salud Consultorio Individual:** $60,000/mes | Instalación $350,000 | 2 usuarios | 80 pacientes | 1 consultorio | 1 Smart TV | 10 GB | 80 IA/mes.
  2. **Salud Equipo Médico (2 a 3 Médicos):** $140,000/mes | Instalación $850,000 | 5 usuarios | 180 pacientes | 3 consultorios | 1 Smart TV | 25 GB | 200 IA/mes.
  3. **Salud Policlínica / Sindical (Base Camioneros):** $300,000/mes | Instalación $2,000,000 | 15 usuarios | 300 pacientes | 6 consultorios | 2 Smart TVs | 50 GB | 400 IA/mes.
  4. **Salud Clínica Integral / Sanatorio:** $680,000/mes | Instalación $4,200,000 | 50 usuarios | 1,500 pacientes | 20 consultorios | 6 Smart TVs | 200 GB | 1,500 IA/mes.
- **Hardware ESP32:** Desarrollo independiente, siempre cotizado y facturado aparte.
- **Landing page (`/`)** 100% enfocada en Clínicas, Hospitales, Sanatorios y Consultorios Particulares.

-- 03_vistas.sql - BiblioHoy (MySQL 8+)
-- RN-01: disponibilidad DERIVADA (no almacenada)
-- RN-04: alerta estricta (igualdad NO alerta)
-- RN-05: minimo NULL => sin alerta
USE bibliohoy;

CREATE OR REPLACE VIEW v_disponibilidad AS
SELECT
  l.id AS libro_id,
  l.titulo,
  l.autor,
  l.minimo_disponible,
  COALESCE(SUM(CASE WHEN m.tipo = 'INGRESO' THEN m.cantidad ELSE 0 END), 0)
  - COALESCE(SUM(CASE WHEN m.tipo = 'SALIDA'  THEN m.cantidad ELSE 0 END), 0) AS disponibilidad
FROM libros l
LEFT JOIN movimientos m ON m.libro_id = l.id
GROUP BY l.id, l.titulo, l.autor, l.minimo_disponible;

-- Alertas: solo cuando hay umbral Y disponibilidad < minimo (estricto)
CREATE OR REPLACE VIEW v_alertas AS
SELECT
  libro_id,
  titulo,
  autor,
  disponibilidad,
  minimo_disponible AS minimo,
  (minimo_disponible - disponibilidad) AS brecha
FROM v_disponibilidad
WHERE minimo_disponible IS NOT NULL
  AND disponibilidad < minimo_disponible
ORDER BY brecha DESC, titulo ASC;

-- Resumen: responde la pregunta base
CREATE OR REPLACE VIEW v_resumen AS
SELECT
  COUNT(*) AS libros_en_alerta,
  COALESCE(SUM(brecha), 0) AS brecha_total
FROM v_alertas;

-- Consultas de verificacion (dataset dorado esperado)
-- SELECT * FROM v_disponibilidad ORDER BY titulo; -- Base de Datos=2, Programacion I=2, Redes=4
-- SELECT * FROM v_alertas;                        -- solo Base de Datos (brecha 1)
-- SELECT * FROM v_resumen;                        -- 1, 1

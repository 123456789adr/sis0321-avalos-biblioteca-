-- 02_seed.sql - BiblioHoy (MySQL 8+)
-- Dataset dorado (reproducible). Fechas fijas (no CURRENT_DATE).
USE bibliohoy;

-- Usuarios demo (password hash bcrypt de "password")
INSERT INTO users (name,email,password,role,created_at,updated_at) VALUES
('Biblio Tecario','bibliotecario@bibliohoy.test','$2y$12$CwCbolDsX9nMxAkm4Pl2.eygMealhEZdHIuv0ub0bz.PvsYIzIcq6','bibliotecario',NOW(),NOW()),
('Direccion','direccion@bibliohoy.test','$2y$12$CwCbolDsX9nMxAkm4Pl2.eygMealhEZdHIuv0ub0bz.PvsYIzIcq6','direccion',NOW(),NOW()),
('Estudiante Demo','estudiante@bibliohoy.test','$2y$12$CwCbolDsX9nMxAkm4Pl2.eygMealhEZdHIuv0ub0bz.PvsYIzIcq6','estudiante',NOW(),NOW())
ON DUPLICATE KEY UPDATE name=VALUES(name);

-- Libros (dataset dorado)
INSERT INTO libros (id,titulo,autor,isbn,minimo_disponible,created_at,updated_at) VALUES
(1,'Base de Datos','Autor BD','ISBN-BD-001',3,NOW(),NOW()),
(2,'Programacion I','Autor Prog','ISBN-PROG-001',2,NOW(),NOW()),
(3,'Redes','Autor Redes','ISBN-RED-001',NULL,NOW(),NOW())
ON DUPLICATE KEY UPDATE titulo=VALUES(titulo), autor=VALUES(autor), minimo_disponible=VALUES(minimo_disponible);

-- Movimientos (fechas fijas). Idempotente para el dataset dorado.
DELETE FROM movimientos WHERE libro_id IN (1,2,3);

-- Base de Datos: 5 ingreso, 3 salida => disponibilidad 2, minimo 3 => ALERTA (brecha 1)
INSERT INTO movimientos (libro_id,tipo,cantidad,fecha,created_at,updated_at) VALUES
(1,'INGRESO',5,'2026-12-10',NOW(),NOW()),
(1,'SALIDA', 3,'2026-12-12',NOW(),NOW());

-- Programacion I: 2 ingreso => disponibilidad 2, minimo 2 => SIN ALERTA (igualdad, RN-04)
INSERT INTO movimientos (libro_id,tipo,cantidad,fecha,created_at,updated_at) VALUES
(2,'INGRESO',2,'2026-12-10',NOW(),NOW());

-- Redes: 4 ingreso => disponibilidad 4, minimo NULL => SIN ALERTA (RN-05)
INSERT INTO movimientos (libro_id,tipo,cantidad,fecha,created_at,updated_at) VALUES
(3,'INGRESO',4,'2026-12-10',NOW(),NOW());

-- NOTA: los hashes de arriba son placeholders si ejecutas este SQL suelto.
-- Para credenciales reales usa: php artisan migrate --seed (recomendado).


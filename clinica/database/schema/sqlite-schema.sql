CREATE TABLE IF NOT EXISTS "migrations"(
  "id" integer primary key autoincrement not null,
  "migration" varchar not null,
  "batch" integer not null
);
CREATE TABLE IF NOT EXISTS "cache"(
  "key" varchar not null,
  "value" text not null,
  "expiration" integer not null,
  primary key("key")
);
CREATE TABLE IF NOT EXISTS "cache_locks"(
  "key" varchar not null,
  "owner" varchar not null,
  "expiration" integer not null,
  primary key("key")
);
CREATE TABLE IF NOT EXISTS "jobs"(
  "id" integer primary key autoincrement not null,
  "queue" varchar not null,
  "payload" text not null,
  "attempts" integer not null,
  "reserved_at" integer,
  "available_at" integer not null,
  "created_at" integer not null
);
CREATE INDEX "jobs_queue_index" on "jobs"("queue");
CREATE TABLE IF NOT EXISTS "job_batches"(
  "id" varchar not null,
  "name" varchar not null,
  "total_jobs" integer not null,
  "pending_jobs" integer not null,
  "failed_jobs" integer not null,
  "failed_job_ids" text not null,
  "options" text,
  "cancelled_at" integer,
  "created_at" integer not null,
  "finished_at" integer,
  primary key("id")
);
CREATE TABLE IF NOT EXISTS "failed_jobs"(
  "id" integer primary key autoincrement not null,
  "uuid" varchar not null,
  "connection" text not null,
  "queue" text not null,
  "payload" text not null,
  "exception" text not null,
  "failed_at" datetime not null default CURRENT_TIMESTAMP
);
CREATE UNIQUE INDEX "failed_jobs_uuid_unique" on "failed_jobs"("uuid");
CREATE TABLE IF NOT EXISTS "roles"(
  "id" integer primary key autoincrement not null,
  "nombre" varchar not null,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE UNIQUE INDEX "roles_nombre_unique" on "roles"("nombre");
CREATE TABLE IF NOT EXISTS "usuarios"(
  "id" integer primary key autoincrement not null,
  "username" varchar not null,
  "password" varchar not null,
  "nombre" varchar not null,
  "apellido" varchar not null,
  "edad" integer not null,
  "fecha_nac" date not null,
  "role_id" integer not null,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("role_id") references "roles"("id") on delete cascade
);
CREATE UNIQUE INDEX "usuarios_username_unique" on "usuarios"("username");
CREATE TABLE IF NOT EXISTS "alergias"(
  "id" integer primary key autoincrement not null,
  "nombre" varchar not null,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE UNIQUE INDEX "alergias_nombre_unique" on "alergias"("nombre");
CREATE TABLE IF NOT EXISTS "especialidad"(
  "id" integer primary key autoincrement not null,
  "nombre" varchar not null,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE UNIQUE INDEX "especialidad_nombre_unique" on "especialidad"("nombre");
CREATE TABLE IF NOT EXISTS "pacientes"(
  "id" integer primary key autoincrement not null,
  "telefono" varchar,
  "direccion" varchar,
  "usuario_id" integer not null,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("usuario_id") references "usuarios"("id") on delete cascade
);
CREATE UNIQUE INDEX "pacientes_usuario_id_unique" on "pacientes"("usuario_id");
CREATE TABLE IF NOT EXISTS "doctores"(
  "id" integer primary key autoincrement not null,
  "licencia" varchar not null,
  "usuario_id" integer not null,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("usuario_id") references "usuarios"("id") on delete cascade
);
CREATE UNIQUE INDEX "doctores_usuario_id_unique" on "doctores"("usuario_id");
CREATE TABLE IF NOT EXISTS "enfermeras"(
  "id" integer primary key autoincrement not null,
  "licencia" varchar not null,
  "usuario_id" integer not null,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("usuario_id") references "usuarios"("id") on delete cascade
);
CREATE UNIQUE INDEX "enfermeras_usuario_id_unique" on "enfermeras"(
  "usuario_id"
);
CREATE TABLE IF NOT EXISTS "secretarias"(
  "id" integer primary key autoincrement not null,
  "licencia" varchar not null,
  "usuario_id" integer not null,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("usuario_id") references "usuarios"("id") on delete cascade
);
CREATE UNIQUE INDEX "secretarias_usuario_id_unique" on "secretarias"(
  "usuario_id"
);
CREATE TABLE IF NOT EXISTS "citas"(
  "id" integer primary key autoincrement not null,
  "paciente_id" integer not null,
  "doctor_id" integer not null,
  "especialidad_id" integer not null,
  "fecha" date not null,
  "hora" time not null,
  "motivo" varchar,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("paciente_id") references "pacientes"("id") on delete cascade,
  foreign key("doctor_id") references "doctores"("id") on delete cascade,
  foreign key("especialidad_id") references "especialidad"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "historial_medico"(
  "id" integer primary key autoincrement not null,
  "cita_id" integer not null,
  "diagnostico" text,
  "observaciones" text,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("cita_id") references "citas"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "antecedentes_medicos"(
  "id" integer primary key autoincrement not null,
  "paciente_id" integer not null,
  "descripcion" text,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("paciente_id") references "pacientes"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "receta"(
  "id" integer primary key autoincrement not null,
  "historial_medico_id" integer not null,
  "fecha" date not null,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("historial_medico_id") references "historial_medico"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "detalle_receta"(
  "id" integer primary key autoincrement not null,
  "receta_id" integer not null,
  "medicamento" varchar not null,
  "dosis" varchar not null,
  "frecuencia" varchar not null,
  "duracion" varchar not null,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("receta_id") references "receta"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "paciente_alergia"(
  "id" integer primary key autoincrement not null,
  "paciente_id" integer not null,
  "alergia_id" integer not null,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("paciente_id") references "pacientes"("id") on delete cascade,
  foreign key("alergia_id") references "alergias"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "doctor_especialidad"(
  "id" integer primary key autoincrement not null,
  "doctor_id" integer not null,
  "especialidad_id" integer not null,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("doctor_id") references "doctores"("id") on delete cascade,
  foreign key("especialidad_id") references "especialidad"("id") on delete cascade
);

INSERT INTO migrations VALUES(1,'0001_01_01_000001_create_cache_table',1);
INSERT INTO migrations VALUES(2,'0001_01_01_000002_create_jobs_table',1);
INSERT INTO migrations VALUES(3,'2025_11_24_164032_create_roles_table',1);
INSERT INTO migrations VALUES(4,'2025_11_24_164041_create_usuarios_table',1);
INSERT INTO migrations VALUES(5,'2025_11_24_164047_create_alergias_table',1);
INSERT INTO migrations VALUES(6,'2025_11_24_164051_create_especialidad_table',1);
INSERT INTO migrations VALUES(7,'2025_11_24_164055_create_pacientes_table',1);
INSERT INTO migrations VALUES(8,'2025_11_24_164059_create_doctores_table',1);
INSERT INTO migrations VALUES(9,'2025_11_24_164103_create_enfermeras_table',1);
INSERT INTO migrations VALUES(10,'2025_11_24_164108_create_secretarias_table',1);
INSERT INTO migrations VALUES(11,'2025_11_24_164112_create_citas_table',1);
INSERT INTO migrations VALUES(12,'2025_11_24_164116_create_historial_medico_table',1);
INSERT INTO migrations VALUES(13,'2025_11_24_164140_create_antecedentes_medicos_table',1);
INSERT INTO migrations VALUES(14,'2025_11_24_164146_create_receta_table',1);
INSERT INTO migrations VALUES(15,'2025_11_24_164152_create_detalle_receta_table',1);
INSERT INTO migrations VALUES(16,'2025_11_24_164157_create_paciente_alergia_table',1);
INSERT INTO migrations VALUES(17,'2025_11_24_164201_create_doctor_especialidad_table',1);

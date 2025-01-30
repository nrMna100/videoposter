CREATE TABLE IF NOT EXISTS "migrations"(
  "id" integer primary key autoincrement not null,
  "migration" varchar not null,
  "batch" integer not null
);
CREATE TABLE IF NOT EXISTS "users"(
  "id" integer primary key autoincrement not null,
  "name" varchar not null,
  "email" varchar not null,
  "email_verified_at" datetime,
  "password" varchar not null,
  "remember_token" varchar,
  "created_at" datetime,
  "updated_at" datetime,
  "permissions" text
);
CREATE UNIQUE INDEX "users_email_unique" on "users"("email");
CREATE TABLE IF NOT EXISTS "password_reset_tokens"(
  "email" varchar not null,
  "token" varchar not null,
  "created_at" datetime,
  primary key("email")
);
CREATE TABLE IF NOT EXISTS "sessions"(
  "id" varchar not null,
  "user_id" integer,
  "ip_address" varchar,
  "user_agent" text,
  "payload" text not null,
  "last_activity" integer not null,
  primary key("id")
);
CREATE INDEX "sessions_user_id_index" on "sessions"("user_id");
CREATE INDEX "sessions_last_activity_index" on "sessions"("last_activity");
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
  "slug" varchar not null,
  "name" varchar not null,
  "permissions" text,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE UNIQUE INDEX "roles_slug_unique" on "roles"("slug");
CREATE TABLE IF NOT EXISTS "role_users"(
  "user_id" integer not null,
  "role_id" integer not null,
  foreign key("user_id") references "users"("id") on delete cascade on update cascade,
  foreign key("role_id") references "roles"("id") on delete cascade on update cascade,
  primary key("user_id", "role_id")
);
CREATE TABLE IF NOT EXISTS "attachments"(
  "id" integer primary key autoincrement not null,
  "name" text not null,
  "original_name" text not null,
  "mime" varchar not null,
  "extension" varchar,
  "size" integer not null default '0',
  "sort" integer not null default '0',
  "path" text not null,
  "description" text,
  "alt" text,
  "hash" text,
  "disk" varchar not null default 'public',
  "user_id" integer,
  "group" varchar,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE TABLE IF NOT EXISTS "attachmentable"(
  "id" integer primary key autoincrement not null,
  "attachmentable_type" varchar not null,
  "attachmentable_id" integer not null,
  "attachment_id" integer not null,
  foreign key("attachment_id") references "attachments"("id") on delete cascade on update cascade
);
CREATE INDEX "attachmentable_attachmentable_type_attachmentable_id_index" on "attachmentable"(
  "attachmentable_type",
  "attachmentable_id"
);
CREATE TABLE IF NOT EXISTS "notifications"(
  "id" varchar not null,
  "type" varchar not null,
  "notifiable_type" varchar not null,
  "notifiable_id" integer not null,
  "data" text not null,
  "read_at" datetime,
  "created_at" datetime,
  "updated_at" datetime,
  primary key("id")
);
CREATE INDEX "notifications_notifiable_type_notifiable_id_index" on "notifications"(
  "notifiable_type",
  "notifiable_id"
);
CREATE TABLE IF NOT EXISTS "products"(
  "id" integer primary key autoincrement not null,
  "country_id" integer,
  "theme_id" integer,
  "city_ru" varchar,
  "city_kz" varchar,
  "created_at" datetime,
  "updated_at" datetime,
  "description_kz" text,
  "description_ru" text
);
CREATE TABLE IF NOT EXISTS "product_cities"(
  "id" integer primary key autoincrement not null,
  "product_id" integer not null,
  "order" integer not null default '1',
  "name_ru" varchar,
  "name_kz" varchar,
  "night_count" integer,
  "date" date,
  "cost" integer,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE TABLE IF NOT EXISTS "countries"(
  "id" integer primary key autoincrement not null,
  "name_ru" varchar,
  "name_kz" varchar,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE TABLE IF NOT EXISTS "themes"(
  "id" integer primary key autoincrement not null,
  "is_active" tinyint(1),
  "template" integer,
  "name" varchar,
  "title_color" varchar,
  "description_color" varchar,
  "departure_background" varchar,
  "departure_color" varchar,
  "destination_background" varchar,
  "destination_color" varchar,
  "date_background" varchar,
  "date_color" varchar,
  "price_background" varchar,
  "price_color" varchar,
  "background_type" integer,
  "created_at" datetime,
  "updated_at" datetime,
  "departure_background_transparency" integer default '100',
  "destination_background_transparency" integer default '100',
  "date_background_transparency" integer default '100',
  "price_background_transparency" integer default '100'
);
CREATE TABLE IF NOT EXISTS "notification_channels"(
  "id" integer primary key autoincrement not null,
  "is_available" tinyint(1) default '0',
  "name" varchar,
  "processor" varchar not null,
  "contact" varchar not null,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE TABLE IF NOT EXISTS "media"(
  "id" integer primary key autoincrement not null,
  "created_at" datetime,
  "updated_at" datetime,
  "name" text not null,
  "original_name" text not null,
  "mime" varchar not null,
  "extension" varchar,
  "size" integer not null default '0',
  "path" text not null,
  "hash" text
);
CREATE TABLE IF NOT EXISTS "tags"(
  "id" integer primary key autoincrement not null,
  "created_at" datetime,
  "updated_at" datetime,
  "name" varchar not null
);
CREATE TABLE IF NOT EXISTS "media_tags"(
  "id" integer primary key autoincrement not null,
  "created_at" datetime,
  "updated_at" datetime,
  "media_id" integer not null,
  "tag_id" integer not null,
  foreign key("media_id") references "media"("id") on delete cascade,
  foreign key("tag_id") references "tags"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "templates"(
  "id" integer primary key autoincrement not null,
  "name" varchar,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE TABLE IF NOT EXISTS "posts"(
  "id" integer primary key autoincrement not null,
  "media_id" integer not null,
  "template_id" integer not null,
  "name" varchar,
  "is_new" tinyint(1) not null default '1',
  "created_at" datetime,
  "updated_at" datetime
);
CREATE TABLE IF NOT EXISTS "properties"(
  "id" integer primary key autoincrement not null,
  "template_id" integer not null,
  "name" varchar,
  "order" integer,
  "type" varchar,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE TABLE IF NOT EXISTS "property_positions"(
  "id" integer primary key autoincrement not null,
  "property_id" integer not null,
  "x1" integer,
  "y1" integer,
  "x2" integer,
  "y2" integer,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE TABLE IF NOT EXISTS "property_colors"(
  "id" integer primary key autoincrement not null,
  "property_id" integer not null,
  "bg_color" varchar,
  "border_color" varchar,
  "font_color" varchar,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE TABLE IF NOT EXISTS "property_data"(
  "id" integer primary key autoincrement not null,
  "post_id" integer not null,
  "property_id" integer not null,
  "font_size" varchar,
  "text" varchar,
  "rx" integer,
  "ry" integer,
  "created_at" datetime,
  "updated_at" datetime
);

INSERT INTO migrations VALUES(1,'0001_01_01_000000_create_users_table',1);
INSERT INTO migrations VALUES(2,'0001_01_01_000001_create_cache_table',1);
INSERT INTO migrations VALUES(3,'0001_01_01_000002_create_jobs_table',1);
INSERT INTO migrations VALUES(4,'2015_04_12_000000_create_orchid_users_table',2);
INSERT INTO migrations VALUES(5,'2015_10_19_214424_create_orchid_roles_table',2);
INSERT INTO migrations VALUES(6,'2015_10_19_214425_create_orchid_role_users_table',2);
INSERT INTO migrations VALUES(7,'2016_08_07_125128_create_orchid_attachmentstable_table',2);
INSERT INTO migrations VALUES(8,'2017_09_17_125801_create_notifications_table',2);
INSERT INTO migrations VALUES(20,'2024_08_10_123247_create_products_table',3);
INSERT INTO migrations VALUES(23,'2024_08_10_174413_create_templates_table',3);
INSERT INTO migrations VALUES(26,'2024_08_10_124219_create_product_cities_table',4);
INSERT INTO migrations VALUES(27,'2024_08_10_124538_create_countries_table',4);
INSERT INTO migrations VALUES(28,'2024_08_10_174413_create_themes_table',5);
INSERT INTO migrations VALUES(29,'2024_08_13_111628_create_notification_channels_table',5);
INSERT INTO migrations VALUES(30,'2024_08_15_193924_add_columns_to_products_table',6);
INSERT INTO migrations VALUES(31,'2024_09_26_081955_add_columns_to_themes_table',7);
INSERT INTO migrations VALUES(32,'2025_01_22_065013_create_media_table',8);
INSERT INTO migrations VALUES(44,'2025_01_22_170551_create_media_tags_table',9);
INSERT INTO migrations VALUES(45,'2025_01_22_174926_create_tags_table',9);
INSERT INTO migrations VALUES(56,'2025_01_21_153711_create_templates_table',10);
INSERT INTO migrations VALUES(57,'2025_01_21_163531_create_posts_table',10);
INSERT INTO migrations VALUES(58,'2025_01_21_164233_create_properties_table',10);
INSERT INTO migrations VALUES(59,'2025_01_21_164235_create_property_positions_table',10);
INSERT INTO migrations VALUES(60,'2025_01_21_164237_create_property_colors_table',10);
INSERT INTO migrations VALUES(61,'2025_01_21_164237_create_property_data_table',10);

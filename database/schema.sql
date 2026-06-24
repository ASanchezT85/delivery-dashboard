-- Delivery Dashboard — reference schema (MySQL 8+)
-- The PHP core in src/ is storage-agnostic; this is the suggested persistence model.

CREATE TABLE projects (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    name            VARCHAR(200) NOT NULL,
    client          VARCHAR(200) NULL,
    total_scope     INT UNSIGNED NOT NULL DEFAULT 0,   -- e.g. story points
    started_on      DATE NULL,
    due_on          DATE NULL,
    status          ENUM('planned', 'active', 'paused', 'done') NOT NULL DEFAULT 'planned',
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

CREATE TABLE milestones (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    project_id      BIGINT UNSIGNED NOT NULL,
    title           VARCHAR(200) NOT NULL,
    due_on          DATE NULL,
    completed_at    TIMESTAMP NULL,
    sort_order      INT NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    KEY milestones_project_idx (project_id),
    CONSTRAINT milestones_project_fk FOREIGN KEY (project_id) REFERENCES projects (id) ON DELETE CASCADE
);

CREATE TABLE risks (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    project_id      BIGINT UNSIGNED NOT NULL,
    title           VARCHAR(200) NOT NULL,
    probability     TINYINT UNSIGNED NOT NULL,         -- 1..5
    impact          TINYINT UNSIGNED NOT NULL,         -- 1..5
    mitigation      TEXT NULL,
    is_open         TINYINT(1) NOT NULL DEFAULT 1,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY risks_project_idx (project_id),
    CONSTRAINT risks_project_fk FOREIGN KEY (project_id) REFERENCES projects (id) ON DELETE CASCADE
);

CREATE TABLE progress_snapshots (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    project_id      BIGINT UNSIGNED NOT NULL,
    captured_on     DATE NOT NULL,
    remaining_scope INT UNSIGNED NOT NULL,             -- feeds the burndown
    PRIMARY KEY (id),
    UNIQUE KEY progress_unique (project_id, captured_on),
    CONSTRAINT progress_project_fk FOREIGN KEY (project_id) REFERENCES projects (id) ON DELETE CASCADE
);

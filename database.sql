CREATE TABLE IF NOT EXISTS urls (
    id bigserial PRIMARY KEY,
    name varchar(255) NOT NULL UNIQUE,
    created_at timestamp NOT NULL DEFAULT now()
);

CREATE TABLE IF NOT EXISTS url_checks (
    id bigserial PRIMARY KEY,
    url_id bigint NOT NULL REFERENCES urls (id),
    status_code integer,
    h1 varchar(255),
    title varchar(255),
    description text,
    created_at timestamp NOT NULL DEFAULT now()
);
CREATE TABLE callback_qris (
    id                    BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    reference_no          VARCHAR(64)    NOT NULL,
    partner_reference_no  VARCHAR(64)    NOT NULL,
    transaction_status    VARCHAR(10)    NOT NULL,
    amount                NUMERIC(18, 2) NOT NULL,
    currency              VARCHAR(3)     NOT NULL,
    channel               VARCHAR(64)    NOT NULL,
    contract_id           VARCHAR(64)    NOT NULL,
    brand_name            VARCHAR(128)   NOT NULL,
    rrn                   VARCHAR(32)    NOT NULL,
    buyer_ref             VARCHAR(64)    NOT NULL,
    terminal_id           VARCHAR(32)    NOT NULL,
    raw_payload           JSONB          NOT NULL,
    created_at            TIMESTAMPTZ(0),
    updated_at            TIMESTAMPTZ(0),

    CONSTRAINT uq_callback_qris_ref_status UNIQUE (reference_no, transaction_status)
);

CREATE INDEX idx_callback_qris_partner_ref ON callback_qris (partner_reference_no);
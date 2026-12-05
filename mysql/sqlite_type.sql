-- ==============================================
-- SQLITE DATA TYPES
-- ==============================================

-- 1. NUMERIC DATA TYPES
-- ----------------------

-- INTEGER : Whole numbers
-- REAL    : Decimal / Floating point numbers
-- NUMERIC : Numbers, dates, boolean etc.
-- DECIMAL : NUMERIC affinity (not fixed precision)
-- BIGINT  : INTEGER affinity
-- SMALLINT: INTEGER affinity

CREATE TABLE numeric_examples (
    id INTEGER PRIMARY KEY,
    age INTEGER,
    salary NUMERIC,
    rating REAL,
    population INTEGER
);

-- 2. STRING DATA TYPES
-- ----------------------

-- TEXT    : String / Large text
-- VARCHAR : TEXT affinity (length limit not enforced)
-- CHAR    : TEXT affinity (fixed length not enforced)

CREATE TABLE string_examples (
    code CHAR(5),
    name VARCHAR(50),
    description TEXT
);

-- 3. DATE & TIME DATA TYPES
-- ----------------------

-- SQLite has no separate DATE or TIME storage class.
-- Dates can be stored as TEXT, REAL or INTEGER.

CREATE TABLE datetime_examples (
    dob TEXT,                 -- '2026-12-05'
    login_time TEXT,          -- '15:30:00'
    created_at TEXT,          -- '2026-12-05 15:30:00'
    updated_at INTEGER        -- Unix timestamp
);

-- 4. BOOLEAN DATA TYPE
-- ----------------------

-- SQLite does not have a separate BOOLEAN storage class.
-- TRUE = 1
-- FALSE = 0

CREATE TABLE boolean_examples (
    is_active INTEGER
);

INSERT INTO boolean_examples VALUES (1);
INSERT INTO boolean_examples VALUES (0);

-- 5. BINARY DATA TYPES
-- ----------------------

-- BLOB : Binary Large Object
-- Used for images, files, binary data.

CREATE TABLE binary_examples (
    file_data BLOB,
    raw BLOB
);

-- ==============================================
-- End of SQLite Data Types
-- ==============================================
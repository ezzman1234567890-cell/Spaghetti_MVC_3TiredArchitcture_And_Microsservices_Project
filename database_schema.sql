CREATE TABLE accounts (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  code TEXT UNIQUE NOT NULL,
  holder TEXT NOT NULL,
  currency TEXT NOT NULL,
  balance REAL NOT NULL
);

CREATE TABLE transfers (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  from_account TEXT NOT NULL,
  to_account TEXT NOT NULL,
  amount REAL NOT NULL,
  from_currency TEXT NOT NULL,
  converted_amount REAL NOT NULL,
  to_currency TEXT NOT NULL,
  created_at TEXT NOT NULL
);

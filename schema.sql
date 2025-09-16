--




--
--

--
-- Procedures
--
CREATE OR REPLACE FUNCTION GetEmployeeLeaveBalance (emp_nip VARCHAR(10)) RETURNS TABLE(initial_balance INTEGER, used_balance INTEGER, current_balance INTEGER, days INTEGER, hours INTEGER, minutes INTEGER) AS $$
DECLARE
    init_bal INTEGER := 0;
    used_bal INTEGER := 0;
BEGIN
    SELECT sisacuti INTO init_bal
    FROM employee WHERE nip = emp_nip;

    SELECT COALESCE(SUM(waktuijin), 0) INTO used_bal
    FROM izin
    WHERE nip = emp_nip
    AND isapprove = 1
    AND cuti = 1
    AND tanggalizin >= (SELECT awal FROM periode ORDER BY id DESC LIMIT 1)
    AND tanggalizin <= (SELECT akhir FROM periode ORDER BY id DESC LIMIT 1);

    RETURN QUERY SELECT
        init_bal,
        used_bal,
        (init_bal - used_bal),
        FLOOR((init_bal - used_bal) / (8 * 60)),
        FLOOR(((init_bal - used_bal) % (8 * 60)) / 60),
        ((init_bal - used_bal) % 60);
END;
$$ LANGUAGE plpgsql;


-- --------------------------------------------------------

--
-- Table structure for table approval
--

CREATE TABLE approval (
  id SERIAL PRIMARY KEY,
  nip varchar(10) NOT NULL,
  approvedby1 varchar(10) NOT NULL,
  approvedby2 varchar(10) NOT NULL
);

--
-- Dumping data for table approval
--

CREATE TABLE employee (
  username varchar(10) NOT NULL,
  password varchar(50) NOT NULL,
  nip varchar(10) NOT NULL,
  namalengkap varchar(50) NOT NULL,
  posisi varchar(70) NOT NULL,
  departemen varchar(100) NOT NULL,
  priviledge SMALLINT NOT NULL DEFAULT 0,
  status varchar(20) NOT NULL DEFAULT 'tendik',
  linkfoto varchar(50) NOT NULL,
  tanggalmasuk date NOT NULL,
  email varchar(50) NOT NULL,
  sisacuti INTEGER NOT NULL,
  pass2 varchar(30) DEFAULT NULL
);

COMMENT ON COLUMN employee.priviledge IS '0:staff; 1:supervisor; 2:hrd; 3:admin';
COMMENT ON COLUMN employee.sisacuti IS 'menit';

--
-- Dumping data for table employee
--

CREATE TABLE izin (
  id SERIAL PRIMARY KEY,
  nip varchar(8) NOT NULL,
  tanggalpengajuan date NOT NULL,
  tanggalizin date NOT NULL,
  jamawal time NOT NULL,
  jamakhir time NOT NULL,
  keterangan varchar(200) NOT NULL,
  isapprove INTEGER NOT NULL,
  approvedby varchar(8) NOT NULL,
  tglapprove date DEFAULT NULL,
  linksurattugas varchar(100) NOT NULL,
  cuti SMALLINT NOT NULL DEFAULT 0,
  jenis INTEGER NOT NULL,
  waktuijin INTEGER NOT NULL,
  kategori_cuti varchar(10) DEFAULT NULL
);

COMMENT ON COLUMN izin.isapprove IS '0:waiting; 1:approved; 2:disapproved, 3: deleted';
COMMENT ON COLUMN izin.jenis IS '1:tugas; 2:terlambat; 3:absen; 4:umum; 5:khusus; 6:izin cuti habis';

--
-- Dumping data for table izin
--

CREATE TABLE maintenance (
  idx INTEGER NOT NULL,
  status text NOT NULL,
  heading varchar(50) NOT NULL,
  content varchar(200) NOT NULL
);

--
-- Dumping data for table maintenance
--

CREATE TABLE periode (
  id SERIAL PRIMARY KEY,
  keterangan varchar(50) NOT NULL,
  awal date NOT NULL,
  akhir date NOT NULL
);

--
-- Dumping data for table periode
--



--
-- Indexes for dumped tables
--

--
-- Indexes for table approval
--
CREATE INDEX idx_approver1 ON approval (approvedby1);
CREATE INDEX idx_approver2 ON approval (approvedby2);

--
-- Indexes for table employee
--
ALTER TABLE employee ADD PRIMARY KEY (username);
ALTER TABLE employee ADD UNIQUE (nip);
CREATE INDEX idx_employee_status ON employee (status);
CREATE INDEX idx_priviledge ON employee (priviledge);
CREATE INDEX idx_email ON employee (email);
CREATE INDEX idx_status ON employee (status);

--
-- Indexes for table izin
--
CREATE INDEX idx_nip_periode ON izin (nip, tanggalizin);
CREATE INDEX idx_approval_status ON izin (isapprove, approvedby);
CREATE INDEX idx_tanggal_jenis ON izin (tanggalizin, jenis);
CREATE INDEX idx_cuti_status ON izin (cuti, isapprove);

--
-- Indexes for table maintenance
--
ALTER TABLE maintenance ADD PRIMARY KEY (idx);

--
-- Indexes for table periode
--




-- --------------------------------------------------------

--
-- Structure for view view_leave_summary
--
DROP VIEW IF EXISTS view_leave_summary;

CREATE VIEW view_leave_summary AS SELECT e.nip AS nip, e.namalengkap AS namalengkap, e.departemen AS departemen, e.sisacuti AS initial_balance, coalesce(sum(case when i.isapprove = 1 and i.cuti = 1 then i.waktuijin else 0 end),0) AS used_balance, e.sisacuti - coalesce(sum(case when i.isapprove = 1 and i.cuti = 1 then i.waktuijin else 0 end),0) AS current_balance FROM (employee e LEFT JOIN izin i ON (e.nip = i.nip AND i.tanggalizin >= (SELECT periode.awal FROM periode ORDER BY periode.id DESC LIMIT 1) AND i.tanggalizin <= (SELECT periode.akhir FROM periode ORDER BY periode.id DESC LIMIT 1))) GROUP BY e.nip, e.namalengkap, e.departemen, e.sisacuti;


CREATE TABLE used_snowmobile_reports (
    product_id INTEGER PRIMARY KEY REFERENCES products(id) ON DELETE CASCADE,
    condition_description TEXT NOT NULL DEFAULT '',
    defects_status TEXT NOT NULL DEFAULT '' CHECK (defects_status IN ('', 'none_found', 'found')),
    defects TEXT NOT NULL DEFAULT '',
    documents TEXT NOT NULL DEFAULT '' CHECK (documents IN ('', 'psm', 'epsm', 'missing')),
    inspection_status TEXT NOT NULL DEFAULT '' CHECK (inspection_status IN ('', 'not_performed', 'performed')),
    inspection_date TEXT NOT NULL DEFAULT '',
    inspection_results TEXT NOT NULL DEFAULT '{}',
    inspection_notes TEXT NOT NULL DEFAULT ''
);

CREATE TABLE used_snowmobile_defect_images (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    product_id INTEGER NOT NULL REFERENCES used_snowmobile_reports(product_id) ON DELETE CASCADE,
    file_id INTEGER REFERENCES files(id) ON DELETE SET NULL,
    UNIQUE (product_id, file_id)
);

CREATE INDEX idx_used_snowmobile_defect_images_file ON used_snowmobile_defect_images(file_id);

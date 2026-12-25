INSERT INTO brands (title, slug)
VALUES ('Не указан', 'brand-unspecified')
ON CONFLICT (slug) DO NOTHING;

UPDATE products
SET brand_id = (SELECT id FROM brands WHERE slug = 'brand-unspecified')
WHERE brand_id IN (SELECT id FROM brands WHERE slug IN ('nordshift', 'nord-shift'));

DELETE FROM brands WHERE slug IN ('nordshift', 'nord-shift');

UPDATE products
SET title = replace(title, 'NORDSHIFT ', '')
WHERE slug IN (
    'demo-snowmobile-tundra-600', 'demo-snowmobile-ridge-800', 'demo-helmet-frost',
    'demo-boots-polar', 'demo-variator-belt-36', 'demo-tunnel-bag-25',
    'demo-snowmobile-diesel', 'demo-snowmobile-electric', 'demo-snowmobile-hybrid',
    'demo-suit-membrane', 'demo-drive-belt-tundra'
);

UPDATE products
SET specifications = json_set(specifications, '$."Совместимая техника"', 'Демо | Tundra 600 | 2026')
WHERE slug = 'demo-drive-belt-tundra'
    AND json_extract(specifications, '$."Совместимая техника"') = 'NORDSHIFT | Tundra 600 | 2026';

UPDATE products
SET brand_id = (SELECT id FROM brands WHERE slug = 'polaris')
WHERE slug = 'polaris-650-switchback' AND title = 'Polaris 650 Switchback'
    AND brand_id = (SELECT id FROM brands WHERE slug = 'arctic-cat')
    AND EXISTS (SELECT 1 FROM brands WHERE slug = 'polaris');

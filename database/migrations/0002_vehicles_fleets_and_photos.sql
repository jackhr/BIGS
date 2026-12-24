-- site/0002_vehicles_fleets_and_photos.sql — which fleets each vehicle is in, its place in each, and its photo.
--
-- Fleets: a vehicle can be in the rental fleet (home page), the taxi fleet and the VIP fleet, each with its own
-- order: <fleet>_position is 1, 2, 3… within that fleet, or NULL when the vehicle is not in it. The admin keeps
-- each fleet numbered without gaps. Until now the fleets came from hard-coded queries; they are filled in here so
-- every page shows exactly what it showed before:
--   rental: showing = 1 and type not taxi/vip, ordered by price_day, vehicle (the old home page query)
--   taxi:   type = 'taxi', plus the Toyota Estima; in id order (the old query had no ORDER BY: id order on live)
--   vip:    type = 'vip', plus the Toyota Prado and the Toyota Hiace; in id order (same)
--
-- Photo: public/uploads/vehicles/700/<image> (and the full size in .../original/). Until now the photo was found
-- from the slug (images/vehicles/<slug>.jpg), so existing vehicles keep that file name
-- (app/bin/import-vehicle-photos.php copies the files into place).
--
-- Only adds: the old site keeps working on this database until the switch.

ALTER TABLE vehicles
  ADD COLUMN rental_position INT NULL,
  ADD COLUMN taxi_position INT NULL,
  ADD COLUMN vip_position INT NULL,
  ADD COLUMN image VARCHAR(191) NULL;

UPDATE vehicles SET image = CONCAT(slug, '.jpg') WHERE image IS NULL;

UPDATE vehicles v
  JOIN (SELECT id, ROW_NUMBER() OVER (ORDER BY price_day, vehicle, id) AS n
          FROM vehicles WHERE showing = 1 AND type NOT IN ('taxi', 'vip')) r ON r.id = v.id
   SET v.rental_position = r.n;

UPDATE vehicles v
  JOIN (SELECT id, ROW_NUMBER() OVER (ORDER BY id) AS n
          FROM vehicles WHERE type = 'taxi' OR slug = 'toyota_estima') r ON r.id = v.id
   SET v.taxi_position = r.n;

UPDATE vehicles v
  JOIN (SELECT id, ROW_NUMBER() OVER (ORDER BY id) AS n
          FROM vehicles WHERE type = 'vip' OR slug IN ('toyota_prado', 'toyota_hiace')) r ON r.id = v.id
   SET v.vip_position = r.n;

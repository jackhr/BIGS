-- site/0003_content.sql — the page content that is now edited in the admin, filled with the old site's text,
-- copied word for word from its pages (faq.php, index.php, antigua.php) so the site looks the same on day one.
--
--   faqs           the FAQ page; starred = also in "Things to Know" on the home page (in the same order)
--   page_texts     single texts by key: the home page intro (heading, subheading, paragraph) and the Antigua text
--   feature_boxes  the boxes under the home page intro (icon = a file in public/assets/img/icon/, without .png)
--   antigua_links  the link list on the Antigua page
--
-- Rich text (answer, value of *_body, body) is HTML limited to paragraphs, bold, italics, lists, links and
-- subheadings: app/data/rich_text.php cleans it on save and again on display.
-- Only adds tables: the old site never reads them.

CREATE TABLE faqs (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    question VARCHAR(255) NOT NULL,
    answer MEDIUMTEXT NOT NULL,
    starred TINYINT(1) NOT NULL DEFAULT 0,
    position INT NOT NULL,
    updated_at DATETIME NOT NULL,
    KEY faqs_position (position)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE page_texts (
    `key` VARCHAR(64) NOT NULL PRIMARY KEY,
    value MEDIUMTEXT NOT NULL,
    updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE feature_boxes (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    icon VARCHAR(64) NOT NULL,
    title VARCHAR(120) NOT NULL,
    body MEDIUMTEXT NOT NULL,
    position INT NOT NULL,
    updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE antigua_links (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    label VARCHAR(120) NOT NULL,
    url VARCHAR(500) NOT NULL,
    position INT NOT NULL,
    updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO faqs (question, answer, starred, position, updated_at) VALUES
('Where are you located?', '<p>We have two locations: English Harbour and the Airport.</p>', 1, 1, NOW()),
('How old do I need to be to rent?', '<p>Renters should be at least 21 years old.</p>', 1, 2, NOW()),
('Do I need a local driver''s permit?', '<p>All non-OECS driver''s license holders must obtain a temporary driver''s permit to drive on island. We provide temporary driver''s licenses at our office.</p>', 1, 3, NOW()),
('When does my rental period end?', '<p>Your rental period ends at the same time as pickup. For example, if you pick up at 8:30am on 1 February, return by 8:30am on 3 February. There will be an hourly charge for late returns; the amount varies based on the vehicle.</p>', 1, 4, NOW()),
('What is the fuel policy?', '<p>Vehicles should be returned with the same amount of fuel you received them with. If the vehicle is returned short of fuel, you will be charged per one-eighth of a tank or any part thereof. The cost per one-eighth varies based on the type of vehicle.</p>', 1, 5, NOW()),
('Are your vehicles insured?', '<p>All our vehicles are Third Party Insured, which covers authorised drivers if they injure someone or damage someone else''s property while using the vehicle in accordance with the rental agreement. For added coverage, purchase LDW.</p>', 1, 6, NOW()),
('What is LDW (Loss Damage Waiver)?', '<p>LDW, where allowed, is not insurance and is not mandatory. If you accept it at the daily rate and the car is used per the agreement, Bigs Car Rental will assume all loss or damage to the car except for the amount of ‘RESPONSIBILITY.’ If you do not accept LDW, you owe for all loss or damage to the car. Your responsibility also includes theft and vandalism. LDW does not cover damage to rims, tyres, interior, windshields, electronic keys, key fobs and fuel.</p>', 1, 7, NOW()),
('Are there cleaning fees?', '<p>A cleaning fee of US$200.00 may be charged if you return the vehicle excessively dirty, with a stained, sandy or wet interior, or with offensive odours such as smoke and fish.</p>', 1, 8, NOW()),
('Can I smoke in the vehicle?', '<p>No. Absolutely no smoking is allowed in our vehicles.</p>', 1, 9, NOW()),
('Is a security deposit required?', '<p>We require a blank, signed credit card charge slip to hold for the duration of your rental for incidental damages. This slip is destroyed or returned at the end of the rental so long as the vehicle is returned in the same condition as delivered at the beginning of your rental.</p>', 1, 10, NOW()),
('Where may I drive my rental car?', '<p>Rental cars are authorized to be driven anywhere in Antigua, but don''t forget that here we drive on the left side of the road.</p>', 0, 11, NOW()),
('Will my credit card cover me for damages?', '<p>Credit card coverages are almost always secondary coverage, which means you must first submit a claim to your own insurance carrier and the credit card company usually covers the excess for comprehensive or collision losses. As with the insurance company policies, restrictions apply. Always call your credit card company prior to rental as coverages often change.</p>', 0, 12, NOW()),
('Can anybody else drive my car rental?', '<p>Yes. You may add up to four additional drivers at no extra cost. All drivers must be listed on the rental contract and meet the driving requirements.</p>', 0, 13, NOW()),
('Do you provide child safety seats and when are they required?', '<p>Yes, we provide child safety seats at an additional cost of US$5 per day. The law requires all children under 4 years of age to be transported in a child restraint system. According to a study by the National Highway Traffic Safety Administration, children are safest when riding in the backseat of the vehicle.</p>', 0, 14, NOW()),
('What if my departure flight is prior to the opening of the car rental office?', '<p>When you rent your car, return arrangements will always be made. The car rental may arrange to have you leave the car at the office, at your hotel or at the Airport, whichever is most convenient for you.</p>', 0, 15, NOW());

INSERT INTO page_texts (`key`, value, updated_at) VALUES
('home_intro_heading', 'Need a Rental Car in Antigua?', NOW()),
('home_intro_subheading', 'Bigs Car Rental offers:', NOW()),
('home_intro_body', '<p>''Bigs Car Rental and Taxi Service'' was started by Antiguan Entrepreneur Kirk Browne in 2001. The purpose of this venture was to provide fast reliable transportation to visitors to the island. We started with a fleet of three cars. Remaining true to our commitment to excellent service, we have grown to accommodate over 60 rentals at one time, provide the best taxi service on the island and offer high quality transfers for VIPs from yachts to private jets and many more.</p>', NOW()),
('antigua_body', '<p>Antigua is a pearl in the Caribbean, an island full of activites and adventure. It is an incredible location to spend the holidays. Antigua has 365 white sandy beaches (one for each day of the year).</p><p>Big''s Car Rental is located in English Harbour, among the main sailing facilities, the Antigua Yacht Club Marina and the Marina Resort (<a href="http://aycmarina.com">AYCMarina.com</a>).</p><p>Antigua is an island that offers many historical sites such as Nelson’s Dockyard, an antique port which is still in use today. In fact, the island is an important hub for sailors from all over the world. During the world famous Antigua Sailing Week, it is possible to see the biggest and most amazing yachts in the world.</p><p>You can get more information about Antigua by checking out the following links:</p>', NOW());

INSERT INTO feature_boxes (icon, title, body, position, updated_at) VALUES
('81-dashboard', '24h Roadside Assistance', '<p>If you breakdown or have any problems, just give us a call and we''ll be by your side ASAP!</p>', 1, NOW()),
('123-id-card', 'Temporary Driving Licence', '<p>We''ll provide all the required documents for driving in Antigua. This cost is US$20 (US$22 by card).</p>', 2, NOW()),
('103-map', 'Free Islandwide Delivery & Pickup', '<p>Whether you''re at the airport or your hotel, we''ll deliver and pickup your vehicle directly to you.</p>', 3, NOW()),
('192-credit-card', 'Easy Payment', '<p>We accept all major credit cards to book vehicles.</p>', 4, NOW());

INSERT INTO antigua_links (label, url, position, updated_at) VALUES
('Antigua-Barbuda.com', 'http://antigua-barbuda.com', 1, NOW()),
('Antigua-Barbuda.org', 'http://antigua-barbuda.org', 2, NOW()),
('Antigua-Barbuda.it', 'http://antigua-barbuda.it', 3, NOW()),
('AntiguaClassics.com', 'http://antiguaclassics.com', 4, NOW()),
('SailingWeek.com', 'http://sailingweek.com', 5, NOW()),
('AntiguaYachtShow.com', 'http://antiguayachtshow.com', 6, NOW()),
('AntiguaNice.com', 'http://antiguanice.com', 7, NOW()),
('TheInnAntigua.com', 'http://theinnantigua.com', 8, NOW()),
('HarmonyHallAntigua.com', 'http://harmonyhallantigua.com', 9, NOW()),
('Antigua-Marina.com', 'http://antigua-marina.com', 10, NOW()),
('Wikipedia.org/Antigua', 'http://en.wikipedia.org/wiki/Antigua', 11, NOW()),
('AntiguaCarnival.com', 'http://antiguacarnival.com', 12, NOW());

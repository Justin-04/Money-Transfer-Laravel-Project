SELECT * FROM money_me_users;
SELECT * FROM id_cards;
SELECT * FROM accounts;
SELECT * FROM transactions;
SELECT * FROM agents;
SELECT * FROM beneficiaries;
SELECT * FROM notifications;


-- get all beneficiaries of a given user
SELECT * FROM beneficiaries
WHERE money_me_user_id = 1;

SELECT * FROM migrations;
SHOW TABLES;

SELECT * FROM money_me_users, id_cards
WHERE money_me_users.id = id_cards.money_me_user_id;


# php artisan make:seeder MoneyMeUserSeeder
# php artisan make:seeder AccountSeeder
# php artisan make:seeder IdCardSeeder
# php artisan migrate:fresh --seed

-- creating a user and associated ID card in the database
# INSERT INTO money_me_users (email,
#                             password,
#                             role,
#                             phone,
#                             address,
#                             photo_path,
#                             is_active,
#                             email_verified_at,
#                             created_at,
#                             updated_at)
# VALUES ('john.doe@example.com',
#         '$2y$10$abcdefghijklmnopqrstuv/hashedpassword', -- hashed password placeholder
#         'user',
#         '+96171234567',
#         'Beirut, Lebanon',
#         'photos/john.jpg',
#         1,
#         NOW(),
#         NOW(),
#         NOW());

# INSERT INTO id_cards (id_number,
#                       first_name,
#                       father_name,
#                       last_name,
#                       mother_name,
#                       place_of_birth,
#                       date_of_birth,
#                       district,
#                       governorate,
#                       gender,
#                       record_number,
#                       village,
#                       money_me_user_id,
#                       created_at,
#                       updated_at)
# VALUES ('123456789',
#         'John',
#         'Michael',
#         'Doe',
#         'Sara',
#         'Beirut',
#         '1990-05-12',
#         'Beirut',
#         'Beirut',
#         'male',
#         '987654321',
#         'Hamra',
#         1,
#         NOW(),
#         NOW());



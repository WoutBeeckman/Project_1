Lavarel version: Laravel Framework 12.43.1

1.  Clone de repository:
        git clone <jouw-repo-link>
        cd Project_1
2.  composer install
3.  -nmp install
    -npm run dev
4.  Importeer uw .env
5.  Zorg dat het volgende is ingesteld:
        DB_CONNECTION=sqlite
        DB_DATABASE=/pad/naar/database.sqlite
6.  php artisan migrate --seed // nodig voor de deafault admin
7.  php artisan serve

Default Admin Account

Email: admin@ehb.be

Username: admin

Password: Password!321


Bronvermelding:
    Basis authenticatie geïnspireerd op: https://github.com/EHB-MCT/back-end-exercises-basic-auth
    Laravel documentation: https://laravel.com/docs
    Blade syntax en helpers: https://laravel.com/docs/blade


Extra info:
    Mails worden naar log gestuurd

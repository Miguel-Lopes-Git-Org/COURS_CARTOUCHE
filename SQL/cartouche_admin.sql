create database cartouche;
create role cartouche_admin password 'admin' login;
grant all on database cartouche to cartouche_admin;

CREATE ROLE cartouche_view password 'view' login;
GRANT SELECT ON client_details_facture TO cartouche_view;
GRANT SELECT ON facture_details TO cartouche_view;
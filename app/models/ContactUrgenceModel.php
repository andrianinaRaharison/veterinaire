<?php

namespace app\models;

class ContactUrgenceModel extends AbstractEntityModel
{
    protected const TABLE = 'contact_urgence';
    protected const PRIMARY_KEY = 'id_contact_urgence';
    protected const FIELDS = ['id_personne', 'id_animal'];
    protected const REQUIRED_FIELDS = ['id_personne', 'id_animal'];
}

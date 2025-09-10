<?php

namespace Darvis\MantaSignup\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Manta\FluxCMS\Traits\HasUploadsTrait;

class Signup extends Model
{
    use HasFactory;
    use SoftDeletes;
    use HasUploadsTrait;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'manta_signups';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        // CMS tracking fields
        'created_by',
        'updated_by',
        'deleted_by',
        'company_id',
        'host',
        'pid',
        'locale',

        // Status fields
        'active',
        'sort',

        // Signup information
        'company',
        'chamber_of_commerce_number',
        'tax_number',
        'contact_person',
        'job_title',
        'title',
        'sex',
        'firstname',
        'lastname',
        'name',
        'email',
        'phone',

        // Address information
        'address',
        'address_nr',
        'zipcode',
        'city',
        'country',
        'birthdate',

        // Communication preferences
        'newsletters',
        'subject',
        'comment',
        'internal_signup',
        'ip',
        'comment_client',
        'comment_internal',
        'option_1',
        'option_2',
        'option_3',
        'option_4',
        'option_5',
        'option_6',
        'option_7',
        'option_8',
        'data',
        'message',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'active' => 'boolean',
        'newsletters' => 'boolean',
        'birthdate' => 'date',
        'data' => 'array',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [];

    /**
     * @param mixed $value
     * @return mixed
     */
    public function getDataAttribute($value)
    {
        return $value ? json_decode($value, true) : [];
    }

    /**
     * Send signup email using the SignupMailService
     *
     * @return bool
     */
    public function sendmail(): bool
    {
        $mailService = app(\Darvis\MantaSignup\Services\SignupMailService::class);
        return $mailService->sendSignupEmail($this);
    }
}

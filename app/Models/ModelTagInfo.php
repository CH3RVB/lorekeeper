<?php
namespace App\Models;

use App\Models\Model;

class ModelTagInfo extends Model
{

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'description', 'parsed_description', 'tag','color','text_color',
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'model_tag_info';

    /**
     * Whether the model contains timestamps to be saved and updated.
     *
     * @var string
     */
    public $timestamps = false;

     /**********************************************************************************************

        ACCESSORS

    **********************************************************************************************/

    /**
     * Get the tag's url.
     *
     * @return string
     */
    public function getUrlAttribute()
    {
        return url('world/tags/' . str_replace(' ', '_', $this->tag));
    }

    /**
     * Get the tag as a formatted link.
     *
     * @return string
     */
    public function getDisplayNameAttribute()
    {
        return '<a href="' . $this->url . '">' . $this->tag . '</a>';
    }

    /**
     * Gets the admin edit URL.
     *
     * @return string
     */
    public function getAdminUrlAttribute() {
        return url('admin/tags/tag-info/edit/'.$this->id);
    }

    /**
     * Gets the power required to edit this model.
     *
     * @return string
     */
    public function getAdminPowerAttribute() {
        return 'edit_data';
    }
}

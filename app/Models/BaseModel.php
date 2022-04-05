<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
/**
 * @method filterWhere($column, $operator, $value)
 * @method filterWhereYear($column, $operator, $value)
 * @method filterWhereMonth($column, $operator, $value)
 * @method whereFullLike($name = null, $value = null)
 * @method filterOrWhere($column, $operator, $value)
 * @method filterWhereIn($column, $operator, $value)
 */
trait BaseModel
{
    use HasFactory;
    public function scopeWhereFullLike($query, $name = null, $value = null)
    {
        return $this->scopeFilterWhere($query, $name, 'like', '%'.$value.'%');
    }

    /**
     * @param $query
     * @param $column
     * @param $operator
     * @param $value
     * @return mixed
     */
    public function scopeFilterWhere($query, $column, $operator, $value)
    {
        /*
         * Neu $value != null va $operator khong phai where like => ok
         * Hoac
         * Neu $value != null va $value != '%%' => 0k (tranh truong hop $value cua scopeWhereFullLike null)
         * */
        if ((!is_null($value) && $operator != 'like')||(!is_null($value) && $value != '%%')) {
            return $query->where($column, $operator, $value);
        }
        return $query;
    }

    /**
     *  @method filterWhereYear($column, $operator, $value)
     */
    public function scopeFilterWhereYear($query, $column, $operator, $value)
    {
        /*
         * Neu $value != null va $perator khong phai where like => ok
         * Hoac
         * Neu $value != null va $value != '%%' => 0k (tranh truong hop $value cua scopeWhereFullLike null)
         * */
        if ((!is_null($value) && $operator != 'like')||(!is_null($value) && $value != '%%')) {
            return $query->whereYear($column, $operator, $value);
        }
        return $query;
    }
    /**
     *  @method filterWhereMonth($column, $operator, $value)
     */
    public function scopeFilterWhereMonth($query, $column, $operator, $value)
    {
        /*
         * Neu $value != null va $perator khong phai where like => ok
         * Hoac
         * Neu $value != null va $value != '%%' => 0k (tranh truong hop $value cua scopeWhereFullLike null)
         * */
        if ((!is_null($value) && $operator != 'like')||(!is_null($value) && $value != '%%')) {
            return $query->whereMonth($column, $operator, $value);
        }
        return $query;
    }

    public function scopeFilterOrWhere($query, $column, $operator, $value)
    {
        /*
         * Neu $value != null va $operator khong phai where like => ok
         * Hoac
         * Neu $value != null va $value != '%%' => 0k (tranh truong hop $value cua scopeWhereFullLike null)
         * */
        if ((!is_null($value) && $operator != 'like')||(!is_null($value) && $value != '%%')) {
            return $query->orWhere($column, $operator, $value);
        }
        return $query;
    }

    public function scopeFilterWhereIn($query, $column, $value)
    {
        /*
         * Neu $value != null va $operator khong phai where like => ok
         * Hoac
         * Neu $value != null va $value != '%%' => 0k (tranh truong hop $value cua scopeWhereFullLike null)
         * */
        if ((!is_null($value))||(!is_null($value) && $value != '%%')) {
            return $query->whereIn($column, $value);
        }
        return $query;
    }
}


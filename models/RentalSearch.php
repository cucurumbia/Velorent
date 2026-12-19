<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Rental;

/**
 * RentalSearch represents the model behind the search form of `app\models\Rental`.
 */
class RentalSearch extends Rental
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'user_id', 'bike_id', 'status_id'], 'integer'],
            [['start_time', 'end_time'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
    $query = Rental::find();

    $dataProvider = new ActiveDataProvider([
        'query' => $query,
    ]);

    $this->load($params);

    if (!$this->validate()) {
        return $dataProvider;
    }

    // Проверка роли текущего пользователя
    $currentUser = Yii::$app->user->identity;

    if ($currentUser && !$currentUser->isAdmin()) {
        // Клиент видит только свои заявки
        $query->andWhere(['user_id' => $currentUser->id]);
    }

    // Фильтры поиска
    $query->andFilterWhere([
        'id' => $this->id,
        'user_id' => $this->user_id,
        'bike_id' => $this->bike_id,
        'start_time' => $this->start_time,
        'end_time' => $this->end_time,
        'status_id' => $this->status_id,
    ]);

    return $dataProvider;
    }
}

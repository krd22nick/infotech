<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use GuzzleHttp\Psr7;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;

/**
 * This is the model class for table "book".
 *
 * @property int $id
 * @property string $title
 * @property int $year
 * @property string|null $description
 * @property string|null $isbn
 * @property string|null $photo
 *
 * @property Author[] $authors
 * @property BookAuthor[] $bookAuthors
 */
class Book extends ActiveRecord
{
    public array $author = []; // Поле для хранения выбранных авторов

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'book';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['description', 'isbn', 'photo'], 'default', 'value' => null],
            [['title', 'year', 'author'], 'required'],
            [['year'], 'integer', 'min' => 1000, 'max' => 9999],
            [['description'], 'string'],
            [['title', 'photo'], 'string', 'max' => 255],
            [['isbn'], 'string', 'max' => 17],
            [['isbn'], 'match', 'pattern' => '/^(?:\d{1}-\d{3}-\d{5}-\d{1}|\d{3}-\d{1}-\d{3}-\d{5}-\d{1})$/', 'message' => 'ISBN должен соответствовать формату ISBN-10 или ISBN-13.'],
            [['author'], 'validateAuthors'], // Кастомная валидация для авторов
        ];
    }

    public function validateAuthors($attribute, $params)
    {
        if (!is_array($this->$attribute) || empty($this->$attribute)) {
            $this->addError($attribute, 'Выберите хотя бы одного автора');
        }
        if (!is_array($this->$attribute) || empty($this->$attribute)) {
            $this->addError($attribute, 'At least one author must be selected.');
            return;
        }
        // Проверяем, что все ID авторов существуют
        foreach ($this->$attribute as $authorId) {
            if (!Author::findOne($authorId)) {
                $this->addError($attribute, 'Selected author ID ' . $authorId . ' does not exist.');
            }
        }
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'year' => 'Year',
            'description' => 'Description',
            'isbn' => 'Isbn',
            'photo' => 'Photo',
        ];
    }

    /**
     * Gets query for [[Authors]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAuthors()
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])->viaTable('book_author', ['book_id' => 'id']);
    }

    /**
     * Gets query for [[BookAuthors]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBookAuthors()
    {
        return $this->hasMany(BookAuthor::class, ['book_id' => 'id']);
    }

    // Отправление SMS (нотификации)
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        if ($insert) {
            $this->sendNotifications();
        }
    }

    public function sendNotifications()
    {
        $authors = $this->authors;
        foreach ($authors as $author) {
            $subscriptions = $author->subscriptions;
            foreach ($subscriptions as $sub) {
                $this->sendSms($sub->phone, "Доступна новая книга {$author->full_name}: {$this->title}");
            }
        }
    }

    private function sendSms($phone, $message)
    {
        $apiKey = Yii::$app->params['smsApikey'];
        $url = "https://smspilot.ru/api.php?send=" . urlencode($message) . "&to=" . urlencode($phone) . "&apikey={$apiKey}";

//        // 1) by file_get_contents
//        $response = file_get_contents($url);

//        // 2) by curl
//        $ch = curl_init($url);
//        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//        $response = curl_exec($ch);
//        curl_close($ch);

        // 3) by Guzzle
        $client = new Client();
        try {
            $data = $client->request('GET', $url);
        } catch (ClientException $e) {
            echo Psr7\Message::toString($e->getRequest());
            echo Psr7\Message::toString($e->getResponse());
        }
        $response = $data->getBody();

        if (strpos(mb_strtolower($response), 'error') === false) {
            Yii::$app->session->setFlash('success', 'Subscribers notified');
        } else {
            Yii::$app->session->setFlash('error', "sendSms error: $response");
        }
    }

}

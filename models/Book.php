<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;

/**
 * Book model
 *
 * @property int $id
 * @property string $title
 * @property int $year
 * @property string|null $description
 * @property string|null $isbn
 * @property string|null $cover_photo
 * @property int $created_at
 * @property int $updated_at
 *
 * @property Author[] $authors
 * @property UploadedFile $coverFile
 */
class Book extends ActiveRecord
{
    public $author_ids = [];
    public $coverFile;

    public static function tableName()
    {
        return '{{%books}}';
    }

    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public function rules()
    {
        return [
            [['title', 'year'], 'required'],
            [['year'], 'integer', 'min' => 1000, 'max' => 2100],
            [['description'], 'string'],
            [['title', 'isbn', 'cover_photo'], 'string', 'max' => 255],
            [['isbn'], 'unique'],
            [['title', 'description'], 'trim'],
            [['author_ids'], 'safe'],
            [['coverFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg', 'maxSize' => 1024 * 1024 * 2, 'checkExtensionByMimeType' => false],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Название',
            'year' => 'Год выпуска',
            'description' => 'Описание',
            'isbn' => 'ISBN',
            'cover_photo' => 'Фото обложки',
            'created_at' => 'Создано',
            'updated_at' => 'Обновлено',
            'author_ids' => 'Авторы',
            'coverFile' => 'Загрузить фото',
        ];
    }

    public function getAuthors()
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])
            ->viaTable('{{%book_author}}', ['book_id' => 'id']);
    }

    public function afterFind()
    {
        parent::afterFind();
        $this->author_ids = $this->getAuthors()->select('id')->column();
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        // Сохранение связи с авторами
        if (is_array($this->author_ids)) {
            $this->unlinkAll('authors', true);
            foreach ($this->author_ids as $author_id) {
                $author = Author::findOne($author_id);
                if ($author) {
                    $this->link('authors', $author);
                }
            }

            // Отправка SMS подписчикам при создании новой книги
            // Важно: отправляем ПОСЛЕ создания связей с авторами
            if ($insert) {
                $this->notifySubscribers();
            }
        }
    }

    public function upload()
    {
        if ($this->validate()) {
            $filename = uniqid() . '.' . $this->coverFile->extension;
            $path = Yii::getAlias('@webroot/uploads/covers/') . $filename;

            if ($this->coverFile->saveAs($path)) {
                $this->cover_photo = $filename;
                return true;
            }
        }
        return false;
    }

    protected function notifySubscribers()
    {
        $smsPilot = Yii::$app->smsPilot;

        // Получаем авторов заново, чтобы убедиться что связь установлена
        $this->refresh();
        $authors = $this->getAuthors()->all();

        foreach ($authors as $author) {
            $subscriptions = Subscription::find()
                ->where(['author_id' => $author->id])
                ->all();

            foreach ($subscriptions as $subscription) {
                $message = "Новая книга '{$this->title}' от автора {$author->full_name}";
                $smsPilot->sendSms($subscription->phone, $message);
            }
        }
    }
}

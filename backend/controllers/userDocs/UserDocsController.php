<?php

namespace backend\controllers\userDocs;

use common\models\search\UserDocs as UserDocsSearch;
use common\models\user\UserDocs;
use yii\web\UploadedFile;
use yii\web\Controller;
use Yii;
use yii\web\NotFoundHttpException;

/**
 * DocsController implements the CRUD actions for Airport model.
 */
class UserDocsController extends Controller
{
    public function actionIndex($user_id)
    {
        $modelUserDocs = new UserDocs(['user_id' => $user_id, 'user_created_id' => Yii::$app->user->identity->id]);
        $modelSearchUserDocs = new UserDocsSearch(['user_id' => $user_id,]);
        $dataProviderUserDocs = $modelSearchUserDocs->search(Yii::$app->request->queryParams);

        /* @var $item UserDocs */
        foreach ($dataProviderUserDocs->getModels() as $item) {
            $result[$item->type][] = $item;
        }

        return $this->render('index', [
            'modelSearchUserDocs' => $modelSearchUserDocs,
            'dataProviderUserDocs' => $dataProviderUserDocs,
            'modelUserDocs' => $modelUserDocs,
            'result' => !empty($result) ? $result : [],
        ]);
    }

    public function actionCreate()
    {
        $modelUserDocs = new UserDocs(['file' => '-']);

        if ($modelUserDocs->load(Yii::$app->request->post())) {
            $modelUserDocs->userFile = UploadedFile::getInstance($modelUserDocs, 'userFile');
            if ($modelUserDocs->upload() && $modelUserDocs->save()) {
                return $this->redirect(['/userDocs/user-docs?user_id=' . $modelUserDocs->user_id]);
            }
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * Updates an existing UserDocs model.
     * If update is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $modelUserDocs = $this->findModel($id);

        if ($modelUserDocs->load(Yii::$app->request->post()) && $modelUserDocs->save()) {
            return $this->redirect(['/userDocs/user-docs?user_id=' . $modelUserDocs->user_id]);
        }
    }

    /**
     * Deletes an existing UserDocs model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     * @throws \Throwable
     * @throws \yii\db\StaleObjectException
     */
    public function actionDelete($id)
    {
        $modelUserDocs = $this->findModel($id);
        $modelUserDocs->delete();

        return $this->redirect(['/userDocs/user-docs?user_id=' . $modelUserDocs->user_id]);
    }

    public function actionPrintFile($id)
    {
        $this->layout = '/print/main';

        $model = $this->findModel($id);

        $url = Yii::$app->params['passport_site_url'] . $model->getFullPathFile();

        return $this->render('parts/print-img', ['url' => $url]);
    }

    public function actionDownload($id)
    {
        $modelUserDocs = $this->findModel($id);
        $url = $modelUserDocs::getPathUserDocFile($modelUserDocs->user_id) . '/' . $modelUserDocs->file;

        if (file_exists($url)) {
            if (ob_get_level()) {
                ob_end_clean();
            }

            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename=' . basename($url));
            header('Content-Transfer-Encoding: binary');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($url));

            if ($fd = fopen($url, 'rb')) {
                while (!feof($fd)) {
                    print fread($fd, 1024);
                }
                fclose($fd);
            }
            exit;
        }
    }

    /**
     * Finds the UserDocs model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return UserDocs the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = UserDocs::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
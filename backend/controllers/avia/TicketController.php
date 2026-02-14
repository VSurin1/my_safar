<?php

namespace backend\controllers\avia;

use common\models\avia\AviaLuggage;
use common\models\avia\AviaTicket;
use common\models\avia\AviaTicketAgentPrices;
use common\models\avia\AviaTransfer;
use Yii;
use Throwable;
use yii\base\Exception;
use yii\db\StaleObjectException;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;
use yii\web\UploadedFile;
use common\models\DynamicFormModel;
use yii\base\Model;

/**
 * TicketController implements the CRUD actions for AviaTicket model.
 */
class TicketController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Displays a single AviaTicket model.
     *
     * @param $id
     * @return string
     * @throws NotFoundHttpException
     */
    public function actionView($id): string
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new AviaTicket model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @param int $aviaDirectionId
     * @return string|Response
     * @throws Exception
     */
    public function actionCreate(int $aviaDirectionId)
    {
        $model = new AviaTicket();
        $modelBigTicket = new AviaTicket();
        $model->avia_direction_id = $aviaDirectionId;
        $aviaTicketAgentPrices = [new AviaTicketAgentPrices()];

        $modelAviaLuggageByHand = new AviaLuggage(['type' => AviaLuggage::TYPE_HAND]);
        $modelAviaLuggageByHandForBigTicket = new AviaLuggage(['type' => AviaLuggage::TYPE_HAND]);
        $modelAviaLuggageByLuggage = new AviaLuggage(['type' => AviaLuggage::TYPE_LUGGAGE]);
        $modelAviaLuggageByLuggageForBigTicket = new AviaLuggage(['type' => AviaLuggage::TYPE_LUGGAGE]);
        $modelAviaLuggageByOversize = new AviaLuggage(['type' => AviaLuggage::TYPE_OVERSIZE]);
        $modelAviaLuggageByOversizeForBigTicket = new AviaLuggage(['type' => AviaLuggage::TYPE_OVERSIZE]);

        $modelName = basename(str_replace('\\', '/', get_class($model)));
        if ($model->load(Yii::$app->request->post($modelName), AviaTicket::TICKET_DEPARTURE) && $model->save()) {
            if (Yii::$app->request->post('flight', false) == 'two-side') {
                $modelBigTicket->load(Yii::$app->request->post('AviaTicket'), 'arrival');
                $modelBigTicket->save();
                if ($modelBigTicket) {
                    $modelBigTicket->departure_ticket_id = $model->id;
                    $modelBigTicket->save(false);

                    $model->arrival_ticket_id = $modelBigTicket->id;
                    $model->save(false);
                }
            }

            $model->fileImageAviaCompany = UploadedFile::getInstance($model, "[" . AviaTicket::TICKET_DEPARTURE . "]" . "fileImageAviaCompany");
            $model->uploadFileImageAviaCompany();

            if (Yii::$app->request->post('flight', false) == 'two-side') {
                $modelBigTicket->fileImageAviaCompany = UploadedFile::getInstance($modelBigTicket, "[" . AviaTicket::TICKET_ARRIVAl . "]" . "fileImageAviaCompany");
                $modelBigTicket->uploadFileImageAviaCompany();
            }

            $modelAviaLuggageByHand->load(Yii::$app->request->post('AviaLuggage')['departure'], 'hand');
            if ($modelAviaLuggageByHand->type && $modelAviaLuggageByHand->weight && $modelAviaLuggageByHand->price) {
                $modelAviaLuggageByHand->avia_ticket_id = $model->id;
                $modelAviaLuggageByHand->save();
            }

            $modelAviaLuggageByHandForBigTicket->load(Yii::$app->request->post('AviaLuggage')['arrival'], 'hand');
            if ($modelAviaLuggageByHandForBigTicket->type && $modelAviaLuggageByHandForBigTicket->weight && $modelAviaLuggageByHandForBigTicket->price) {
                $modelAviaLuggageByHandForBigTicket->avia_ticket_id = $modelBigTicket->id;
                $modelAviaLuggageByHandForBigTicket->save();
            }

            $modelAviaLuggageByLuggage->load(Yii::$app->request->post('AviaLuggage')['departure'], 'luggage');
            if ($modelAviaLuggageByLuggage->type && $modelAviaLuggageByLuggage->weight && $modelAviaLuggageByLuggage->price) {
                $modelAviaLuggageByLuggage->avia_ticket_id = $model->id;
                $modelAviaLuggageByLuggage->save();
            }

            $modelAviaLuggageByLuggageForBigTicket->load(Yii::$app->request->post('AviaLuggage')['arrival'], 'luggage');
            if ($modelAviaLuggageByLuggageForBigTicket->type && $modelAviaLuggageByLuggageForBigTicket->weight && $modelAviaLuggageByLuggageForBigTicket->price) {
                $modelAviaLuggageByLuggageForBigTicket->avia_ticket_id = $modelBigTicket->id;
                $modelAviaLuggageByLuggageForBigTicket->save();
            }

            $modelAviaLuggageByOversize->load(Yii::$app->request->post('AviaLuggage')['departure'], 'oversize');
            if ($modelAviaLuggageByOversize->type && $modelAviaLuggageByOversize->weight && $modelAviaLuggageByOversize->price) {
                $modelAviaLuggageByOversize->avia_ticket_id = $model->id;
                $modelAviaLuggageByOversize->save();
            }

            $modelAviaLuggageByOversizeForBigTicket->load(Yii::$app->request->post('AviaLuggage')['arrival'], 'oversize');
            if ($modelAviaLuggageByOversizeForBigTicket->type && $modelAviaLuggageByOversizeForBigTicket->weight && $modelAviaLuggageByOversizeForBigTicket->price) {
                $modelAviaLuggageByOversizeForBigTicket->avia_ticket_id = $modelBigTicket->id;
                $modelAviaLuggageByOversizeForBigTicket->save();
            }

            $this->saveAviaTransfers($model);
            $this->saveAviaTransfers($modelBigTicket, 'arrival');

            $aviaTicketAgentPrices = DynamicFormModel::createMultiple(AviaTicketAgentPrices::classname(), $aviaTicketAgentPrices);
            Model::loadMultiple($aviaTicketAgentPrices, Yii::$app->request->post());

            $allModels = [];

            if (!empty($aviaTicketAgentPrices) && Model::validateMultiple($allModels)) {
                foreach ($aviaTicketAgentPrices as $item) {
                    $item->avia_ticket_id = $model->id;
                    $item->save();
                }

                foreach ($allModels as $lModel) {
                    $lModel->save(false);
                }
            }

            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'modelBigTicket' => $modelBigTicket,
            'modelAviaLuggageByHand' => $modelAviaLuggageByHand,
            'modelAviaLuggageByHandForBigTicket' => $modelAviaLuggageByHandForBigTicket,
            'modelAviaLuggageByLuggage' => $modelAviaLuggageByLuggage,
            'modelAviaLuggageByLuggageForBigTicket' => $modelAviaLuggageByLuggageForBigTicket,
            'modelAviaLuggageByOversize' => $modelAviaLuggageByOversize,
            'modelAviaLuggageByOversizeForBigTicket' => $modelAviaLuggageByOversizeForBigTicket,
            'aviaTicketAgentPrices' => (empty($aviaTicketAgentPrices)) ? [new AviaTicketAgentPrices()] : $aviaTicketAgentPrices,
        ]);
    }

    /**
     * Updates an existing AviaTicket model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param $id
     * @return string|Response
     * @throws NotFoundHttpException
     * @throws Throwable
     * @throws StaleObjectException
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $modelBigTicket = $model->bigTicket ?? new AviaTicket();

        $aviaTicketAgentPrices = (empty($model->aviaTicketAgentPrices))
            ? [new AviaTicketAgentPrices()]
            : $model->aviaTicketAgentPrices;

        $modelAviaLuggageByHand = $model->getAviaLuggageByType(AviaLuggage::TYPE_HAND);
        if (empty($modelAviaLuggageByHand)) {
            $modelAviaLuggageByHand = new AviaLuggage([
                'avia_ticket_id' => $model->id, 'type' => AviaLuggage::TYPE_HAND
            ]);
        }

        $modelAviaLuggageByHandForBigTicket = $modelBigTicket->getAviaLuggageByType(AviaLuggage::TYPE_HAND);
        if (empty($modelAviaLuggageByHandForBigTicket)) {
            $modelAviaLuggageByHandForBigTicket = new AviaLuggage([
                'avia_ticket_id' => $modelBigTicket->id, 'type' => AviaLuggage::TYPE_HAND
            ]);
        }

        $modelAviaLuggageByLuggage = $model->getAviaLuggageByType(AviaLuggage::TYPE_LUGGAGE);
        if (empty($modelAviaLuggageByLuggage)) {
            $modelAviaLuggageByLuggage = new AviaLuggage([
                'avia_ticket_id' => $model->id, 'type' => AviaLuggage::TYPE_LUGGAGE
            ]);
        }

        $modelAviaLuggageByLuggageForBigTicket = $modelBigTicket->getAviaLuggageByType(AviaLuggage::TYPE_LUGGAGE);
        if (empty($modelAviaLuggageByLuggageForBigTicket)) {
            $modelAviaLuggageByLuggageForBigTicket = new AviaLuggage([
                'avia_ticket_id' => $modelBigTicket->id, 'type' => AviaLuggage::TYPE_LUGGAGE
            ]);
        }

        $modelAviaLuggageByOversize = $model->getAviaLuggageByType(AviaLuggage::TYPE_OVERSIZE);
        if (empty($modelAviaLuggageByOversize)) {
            $modelAviaLuggageByOversize = new AviaLuggage([
                'avia_ticket_id' => $model->id, 'type' => AviaLuggage::TYPE_OVERSIZE
            ]);
        }

        $modelAviaLuggageByOversizeForBigTicket = $modelBigTicket->getAviaLuggageByType(AviaLuggage::TYPE_OVERSIZE);
        if (empty($modelAviaLuggageByOversizeForBigTicket)) {
            $modelAviaLuggageByOversizeForBigTicket = new AviaLuggage([
                'avia_ticket_id' => $modelBigTicket->id, 'type' => AviaLuggage::TYPE_OVERSIZE
            ]);
        }

        if (Yii::$app->request->isPost) {
            $this->saveAviaTicket([
                'model' => $model,
                'modelAviaLuggageByHand' => $modelAviaLuggageByHand,
                'modelAviaLuggageByLuggage' => $modelAviaLuggageByLuggage,
                'modelAviaLuggageByOversize' => $modelAviaLuggageByOversize,
                'aviaTicketAgentPrices' => $aviaTicketAgentPrices,
            ], AviaTicket::TICKET_DEPARTURE);

            if (Yii::$app->request->post('flight', false) == 'two-side') {
                $modelBigTicket = $this->saveAviaTicket([
                    'model' => $modelBigTicket,
                    'modelAviaLuggageByHand' => $modelAviaLuggageByHandForBigTicket,
                    'modelAviaLuggageByLuggage' => $modelAviaLuggageByLuggageForBigTicket,
                    'modelAviaLuggageByOversize' => $modelAviaLuggageByOversizeForBigTicket,
                ], AviaTicket::TICKET_ARRIVAl);

                if ($modelBigTicket) {
                    $modelBigTicket->departure_ticket_id = $model->id;
                    $modelBigTicket->save(false);

                    $model->arrival_ticket_id = $modelBigTicket->id;
                    $model->save(false);
                }
            } else {
                AviaTicket::deleteAll(['departure_ticket_id' => $model->id]);
                $model->arrival_ticket_id = Null;
                $model->save(false);
            }

            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'modelBigTicket' => $modelBigTicket,
            'modelAviaLuggageByHand' => $modelAviaLuggageByHand,
            'modelAviaLuggageByHandForBigTicket' => $modelAviaLuggageByHandForBigTicket,
            'modelAviaLuggageByLuggage' => $modelAviaLuggageByLuggage,
            'modelAviaLuggageByLuggageForBigTicket' => $modelAviaLuggageByLuggageForBigTicket,
            'modelAviaLuggageByOversize' => $modelAviaLuggageByOversize,
            'modelAviaLuggageByOversizeForBigTicket' => $modelAviaLuggageByOversizeForBigTicket,
            'aviaTicketAgentPrices' => $aviaTicketAgentPrices,
        ]);
    }

    /**
     * Deletes an existing AviaTicket model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     *
     * @param $id
     * @return Response
     * @throws NotFoundHttpException
     * @throws StaleObjectException
     * @throws Throwable
     */
    public function actionDelete($id): Response
    {
        $model = $this->findModel($id);
        $aviaDirectionId = $model->aviaDirection->id;
        $model->delete();

        return $this->redirect(['avia/direction/update', 'id' => $aviaDirectionId]);
    }

    /**
     * Возврашает форму для авио пересадок
     *
     * @param string $type
     * @return array
     */
    public function actionGetAviaTransferFrom(string $type = AviaTicket::TICKET_DEPARTURE): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $model = new AviaTransfer();
        return [
            'status' => 'success',
            'data' => [
                'view' => $this->renderAjax('forms/_ticket-transfer-form', ['model' => $model, 'type' => $type]),
            ]
        ];
    }

    /**
     * Finds the AviaTicket model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return AviaTicket the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id): AviaTicket
    {
        if (($model = AviaTicket::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * Сохранение авио пересадок
     *
     * @param $model
     * @param string $type
     * @return void
     */
    private function saveAviaTransfers($model, string $type = 'departure')
    {
        $aviaTransfersData = Yii::$app->request->post('AviaTransfer')[$type] ?? [];
        foreach ($aviaTransfersData as $key => $aviaTransferData) {
            $aviaTransfer = new AviaTransfer(['avia_ticket_id' => $model->id]);
            $aviaTransfer->load($aviaTransfersData, $key);
            $aviaTransfer->save();
        }
    }

    /**
     * @param array $data
     * @param string $type
     * @return AviaTicket
     * @throws Exception
     */
    private function saveAviaTicket(array $data, string $type): AviaTicket
    {
        /**
         * @var $model AviaTicket
         */
        $model = $data['model'];
        $modelAviaLuggageByHand = $data['modelAviaLuggageByHand'];
        $modelAviaLuggageByLuggage = $data['modelAviaLuggageByLuggage'];
        $modelAviaLuggageByOversize = $data['modelAviaLuggageByOversize'];
        $aviaTicketAgentPrices = $data['aviaTicketAgentPrices'] ?? false;

        $modelName = basename(str_replace('\\', '/', get_class($model)));
        if ($model->load(Yii::$app->request->post($modelName), $type) && $model->save()) {
            $model->fileImageAviaCompany = UploadedFile::getInstance($model, "[$type]fileImageAviaCompany");
            $model->uploadFileImageAviaCompany();

            $modelAviaLuggageByHand->load(Yii::$app->request->post('AviaLuggage')[$type], 'hand');
            if ($modelAviaLuggageByHand->type && $modelAviaLuggageByHand->weight && $modelAviaLuggageByHand->price) {
                $modelAviaLuggageByHand->save();
            } else {
                $modelAviaLuggageByHand->type = AviaLuggage::TYPE_HAND;
                $modelAviaLuggageByHand->delete();
            }

            $modelAviaLuggageByLuggage->load(Yii::$app->request->post('AviaLuggage')[$type], 'luggage');
            if ($modelAviaLuggageByLuggage->type && $modelAviaLuggageByLuggage->weight && $modelAviaLuggageByLuggage->price) {
                $modelAviaLuggageByLuggage->save();
            } else {
                $modelAviaLuggageByLuggage->type = AviaLuggage::TYPE_LUGGAGE;
                $modelAviaLuggageByLuggage->delete();
            }

            $modelAviaLuggageByOversize->load(Yii::$app->request->post('AviaLuggage')[$type], 'oversize');
            if ($modelAviaLuggageByOversize->type && $modelAviaLuggageByOversize->weight && $modelAviaLuggageByOversize->price) {
                $modelAviaLuggageByOversize->save();
            } else {
                $modelAviaLuggageByOversize->type = AviaLuggage::TYPE_LUGGAGE;
                $modelAviaLuggageByOversize->delete();
            }

            AviaTransfer::deleteAll(['avia_ticket_id' => $model->id]);
            $this->saveAviaTransfers($model, $type);

            if ($aviaTicketAgentPrices) {
                $aviaTicketAgentPriceOldIDs = ArrayHelper::map($aviaTicketAgentPrices, 'id', 'id');
                $aviaTicketAgentPrices = DynamicFormModel::createMultiple(AviaTicketAgentPrices::classname(), $aviaTicketAgentPrices);
                Model::loadMultiple($aviaTicketAgentPrices, Yii::$app->request->post());
                $aviaTicketAgentPriceDeletedIDs = array_diff(
                    $aviaTicketAgentPriceOldIDs,
                    array_filter(
                        ArrayHelper::map($aviaTicketAgentPrices, 'id', 'id')
                    )
                );
            }

            $allModels = [$model];
            $allModels = array_merge(
                $allModels, $aviaTicketAgentPrices,
            );

            if (Model::validateMultiple($allModels)) {
                if (!empty($aviaTicketAgentPriceDeletedIDs)) {
                    AviaTicketAgentPrices::deleteAll(['id' => $aviaTicketAgentPriceDeletedIDs]);
                }

                foreach ($allModels as $lModel) {
                    $lModel->save(false);
                }
            }
        }

        return $model;
    }
}

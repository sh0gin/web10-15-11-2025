<?php

namespace app\controllers;

use app\models\Route;
use app\models\RouteSeacrh;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * Route3Controller implements the CRUD actions for Route model.
 */
class Route3Controller extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::class,
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Route models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $model = new Route;
        $query = Route::find()
            ->select([

                "type_transport.title",
                'number',
                'length',

            ])
            ->innerJoin('type_transport', 'route.type_transport_id = type_transport.id')
            ->innerJoin('way', 'route.way_id = way.id')
            ->where(['type_transport.title' => 'Трамвай'])
            ->orderBy(['length' => SORT_DESC]);

        // var_dump($query->createCommand()->getSql());
        // die;

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        return $this->render('echo', [
            'dataProvider' => $dataProvider,
            'id' => $model->choise,
        ]);
    }

    /**
     * Displays a single Route model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView()
    {
        $query = Route::find()
            ->select([

                "type_transport.title as title",
                'number',
                'length',

            ])
            ->innerJoin('type_transport', 'route.type_transport_id = type_transport.id')
            ->innerJoin('way', 'route.way_id = way.id')
            ->where(['type_transport.title' => 'Трамвай'])
            ->orderBy(['length' => SORT_DESC]);

        $query = $query->asArray()->all();
        
        $str = 'Вид транспорт;Номер маршрута;Длина маршрута' . "\r\n";
        foreach($query as $e) {
            $str .= $e['title'] . ';'
            . $e['number'] . ';'
            . $e['length'] . "\r\n";
        }

        $str = iconv('utf-8', 'windows-1251', $str);
        Yii::$app->response->sendContentAsFile($str,'Экспорт.csv');
    }

    /**
     * Creates a new Route model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Route();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Route model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Route model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Route model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Route the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Route::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}

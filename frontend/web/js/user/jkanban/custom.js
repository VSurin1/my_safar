var kanban1 = new jKanban({
  element: '#demo1',
  boards: [
    {
      'id': '_todo',
      'title': 'Билеты',
      'item': [
        {
          'title': `<div class="kanban-box"><button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#document-1" style="background-color: transparent!important;border-color: transparent!important;color: #104050;width: auto;height: auto;margin: 0;padding: 0;font-size: 16px;white-space: normal;text-align: left;" data-bs-original-title="" title="">Документ</button><div class="d-flex mt-3"> <ul class="list"> <li><i class="fa fa-paperclip"></i>1</li> </ul> <div class="customers"> <ul> <li class="d-inline-block me-3"> </li> <li class="d-inline-block"><img class="img-20 rounded-circle" src="../assets/images/user/3.jpg" alt="" data-original-title="" title=""></li> <li class="d-inline-block"><img class="img-20 rounded-circle" src="../assets/images/dashboard/1.png" alt="" data-original-title="" title=""></li> </ul> </div> </div> </div>`,
        },
      ]
    },
    {
      'id': '_todo',
      'title': 'Ваучеры',
      'item': [
        {
          'title': `<div class="kanban-box"><button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#document-1" style="background-color: transparent!important;border-color: transparent!important;color: #104050;width: auto;height: auto;margin: 0;padding: 0;font-size: 16px;white-space: normal;text-align: left;" data-bs-original-title="" title="">Документ</button><div class="d-flex mt-3"> <ul class="list"> <li><i class="fa fa-paperclip"></i>1</li> </ul> <div class="customers"> <ul> <li class="d-inline-block me-3"> </li> <li class="d-inline-block"><img class="img-20 rounded-circle" src="../assets/images/user/3.jpg" alt="" data-original-title="" title=""></li> <li class="d-inline-block"><img class="img-20 rounded-circle" src="../assets/images/dashboard/1.png" alt="" data-original-title="" title=""></li> </ul> </div> </div> </div>`,
        },
      ]
    },
    {
      'id': '_todo',
      'title': 'Памятки',
      'item': [
        {
          'title': `<div class="kanban-box"><button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#document-1" style="background-color: transparent!important;border-color: transparent!important;color: #104050;width: auto;height: auto;margin: 0;padding: 0;font-size: 16px;white-space: normal;text-align: left;" data-bs-original-title="" title="">Документ</button><div class="d-flex mt-3"> <ul class="list"> <li><i class="fa fa-paperclip"></i>1</li> </ul> <div class="customers"> <ul> <li class="d-inline-block me-3"> </li> <li class="d-inline-block"><img class="img-20 rounded-circle" src="../assets/images/user/3.jpg" alt="" data-original-title="" title=""></li> <li class="d-inline-block"><img class="img-20 rounded-circle" src="../assets/images/dashboard/1.png" alt="" data-original-title="" title=""></li> </ul> </div> </div> </div>`,
        },
      ]
    },
    {
      'id': '_todo',
      'title': 'Виза',
      'item': [
        {
          'title': `<div class="kanban-box"><button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#document-1" style="background-color: transparent!important;border-color: transparent!important;color: #104050;width: auto;height: auto;margin: 0;padding: 0;font-size: 16px;white-space: normal;text-align: left;" data-bs-original-title="" title="">Документ</button><div class="d-flex mt-3"> <ul class="list"> <li><i class="fa fa-paperclip"></i>1</li> </ul> <div class="customers"> <ul> <li class="d-inline-block me-3"> </li> <li class="d-inline-block"><img class="img-20 rounded-circle" src="../assets/images/user/3.jpg" alt="" data-original-title="" title=""></li> <li class="d-inline-block"><img class="img-20 rounded-circle" src="../assets/images/dashboard/1.png" alt="" data-original-title="" title=""></li> </ul> </div> </div> </div>`,
        },
      ]
    },
    {
      'id': '_todo',
      'title': 'Дополнительные материалы',
      'item': [
        {
          'title': `<div class="kanban-box"><button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#document-1" style="background-color: transparent!important;border-color: transparent!important;color: #104050;width: auto;height: auto;margin: 0;padding: 0;font-size: 16px;white-space: normal;text-align: left;" data-bs-original-title="" title="">Документ</button><div class="d-flex mt-3"> <ul class="list"> <li><i class="fa fa-paperclip"></i>1</li> </ul> <div class="customers"> <ul> <li class="d-inline-block me-3"> </li> <li class="d-inline-block"><img class="img-20 rounded-circle" src="../assets/images/user/3.jpg" alt="" data-original-title="" title=""></li> <li class="d-inline-block"><img class="img-20 rounded-circle" src="../assets/images/dashboard/1.png" alt="" data-original-title="" title=""></li> </ul> </div> </div> </div>`,
        },
      ]
    },
  ]
}) 

var toDoButton = document.getElementById('addToDo')
toDoButton.addEventListener('click', function () {
  kanban3.addElement(
    '_todo', {
    'title': `
                               <a class="kanban-box" href="#"><span class="date">24/7/20</span><span class="badge badge-danger f-right">Argent</span>
                                <img class="mt-2 img-fluid" src="../assets/images/other-images/sidebar-bg.jpg" alt="" data-original-title="" title="">
                                <h6>Test Sidebar</h6>
                                <div class="media"><img class="img-20 me-1 rounded-circle" src="../assets/images/user/3.jpg" alt="" data-original-title="" title="">
                                  <div class="media-body">
                                    <p>Themeforest, australia</p>
                                  </div>
                                </div>
                                <div class="d-flex mt-3">
                                  <ul class="list">
                                    <li><i class="fa fa-comments-o"></i>2</li>
                                    <li><i class="fa fa-paperclip"></i>2</li>
                                    <li><i class="fa fa-eye"></i></i></li>
                                  </ul>
                                  <div class="customers">
                                    <ul>
                                      <li class="d-inline-block me-3">
                                        <p class="f-12">+5</p>
                                      </li>
                                      <li class="d-inline-block"><img class="img-20 rounded-circle" src="../assets/images/user/3.jpg" alt="" data-original-title="" title=""></li>
                                      <li class="d-inline-block"><img class="img-20 rounded-circle" src="../assets/images/user/1.jpg" alt="" data-original-title="" title=""></li>
                                      <li class="d-inline-block"><img class="img-20 rounded-circle" src="../assets/images/user/5.jpg" alt="" data-original-title="" title=""></li>
                                    </ul>
                                  </div>
                                </div></a>
                            `,
  }
  )
})

var addBoardDefault = document.getElementById('addDefault')
addBoardDefault.addEventListener('click', function () {
  kanban3.addBoards(
    [{
      'id': '_default',
      'title': 'Kanban Default',
      'item': [{
        'title': `
                               <a class="kanban-box" href="#"><span class="date">24/7/20</span><span class="badge badge-danger f-right">Argent</span>
                                <h6>Test Sidebar</h6>
                                <div class="media"><img class="img-20 me-1 rounded-circle" src="../assets/images/user/3.jpg" alt="" data-original-title="" title="">
                                  <div class="media-body">
                                    <p>Themeforest, australia</p>
                                  </div>
                                </div>
                                <div class="d-flex mt-3">
                                  <ul class="list">
                                    <li><i class="fa fa-comments-o"></i>2</li>
                                    <li><i class="fa fa-paperclip"></i>2</li>
                                    <li><i class="fa fa-eye"></i></i></li>
                                  </ul>
                                  <div class="customers">
                                    <ul>
                                      <li class="d-inline-block me-3">
                                        <p class="f-12">+5</p>
                                      </li>
                                      <li class="d-inline-block"><img class="img-20 rounded-circle" src="../assets/images/user/3.jpg" alt="" data-original-title="" title=""></li>
                                      <li class="d-inline-block"><img class="img-20 rounded-circle" src="../assets/images/user/1.jpg" alt="" data-original-title="" title=""></li>
                                      <li class="d-inline-block"><img class="img-20 rounded-circle" src="../assets/images/user/5.jpg" alt="" data-original-title="" title=""></li>
                                    </ul>
                                  </div>
                                </div></a>
                            `,
      },

      {
        'title': `
                               <a class="kanban-box" href="#"><span class="date">24/7/20</span><span class="badge badge-danger f-right">Argent</span>
                                <img class="mt-2 img-fluid" src="../assets/images/other-images/maintenance-bg.jpg" alt="" data-original-title="" title="">
                                <h6>Test Sidebar</h6>
                                <div class="media"><img class="img-20 me-1 rounded-circle" src="../assets/images/user/3.jpg" alt="" data-original-title="" title="">
                                  <div class="media-body">
                                    <p>Themeforest, australia</p>
                                  </div>
                                </div>
                                <div class="d-flex mt-3">
                                  <ul class="list">
                                    <li><i class="fa fa-comments-o"></i>2</li>
                                    <li><i class="fa fa-paperclip"></i>2</li>
                                    <li><i class="fa fa-eye"></i></i></li>
                                  </ul>
                                  <div class="customers">
                                    <ul>
                                      <li class="d-inline-block me-3">
                                        <p class="f-12">+5</p>
                                      </li>
                                      <li class="d-inline-block"><img class="img-20 rounded-circle" src="../assets/images/user/3.jpg" alt="" data-original-title="" title=""></li>
                                      <li class="d-inline-block"><img class="img-20 rounded-circle" src="../assets/images/user/1.jpg" alt="" data-original-title="" title=""></li>
                                      <li class="d-inline-block"><img class="img-20 rounded-circle" src="../assets/images/user/5.jpg" alt="" data-original-title="" title=""></li>
                                    </ul>
                                  </div>
                                </div></a>
                            `,
      }
      ]
    }]
  )
})

var removeBoard = document.getElementById('removeBoard')
removeBoard.addEventListener('click', function () {
  kanban3.removeBoard('_done')
})
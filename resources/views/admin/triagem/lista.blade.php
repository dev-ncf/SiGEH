@extends('admin.layout')

@section('pagina')
    <div class="page-wrapper">
        <div class="content container-fluid">

            <div class="page-header">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-sub-header">
                            <h3 class="page-title">Triagem</h3>

                        </div>
                    </div>
                </div>
            </div>

            <div class="student-group-form">
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Morada ...">
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Nome ...">
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Doença ...">
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="search-student-btn">
                            <button type="btn" class="btn btn-primary">Buscar</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="card card-table comman-shadow">
                        <div class="card-body">

                            <div class="page-header">
                                <div class="row align-items-center">
                                    <div class="col">
                                        {{-- <h3 class="page-title">Students</h3> --}}
                                    </div>
                                    <div class="col-auto text-end float-end ms-auto download-grp">
                                        <a href="students.html" class="btn btn-outline-gray me-2 active"><i
                                                class="feather-list"></i></a>
                                        {{-- <a href="students-grid.html" class="btn btn-outline-gray me-2"><i
                                                class="feather-grid"></i></a>
                                        <a href="#" class="btn btn-outline-primary me-2"><i
                                                class="fas fa-download"></i> Download</a> --}}
                                        <a href="#" id="openModal" class="btn btn-primary"><i class="fas fa-plus"></i></a>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table
                                    class="table border-0 star-student table-hover table-center mb-0 datatable table-striped">
                                    <thead class="student-thread">
                                        <tr>
                                            <th>
                                                <div class="form-check check-tables">
                                                    <input class="form-check-input" type="checkbox" value="something">
                                                </div>
                                            </th>
                                            <th>ID</th>
                                            <th>Nome</th>
                                            <th>Idade</th>
                                            <th>Genero</th>
                                            <th>Morada</th>
                                            <th>Contacto</th>
                                            <th>Grupo Sanguineo</th>
                                            <th class="text-end">Acção</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="form-check check-tables">
                                                    <input class="form-check-input" type="checkbox" value="something">
                                                </div>
                                            </td>
                                            <td>PRE2209</td>
                                            <td>
                                                <h2 class="table-avatar">
                                                    
                                                    <a href="student-details.html">Aaliyah</a>
                                                </h2>
                                            </td>
                                            <td>10 A</td>
                                            <td>2 Feb 2002</td>
                                            <td>Jeffrey Wong</td>
                                            <td>097 3584 5870</td>
                                            <td>911 Deer Ridge Drive,USA</td>
                                            <td class="text-end">
                                                <div class="actions ">
                                                    <a href="javascript:;" class="btn btn-sm bg-success-light me-2 ">
                                                        <i class="feather-eye"></i>
                                                    </a>
                                                    <a href="edit-student.html" class="btn btn-sm bg-danger-light">
                                                        <i class="feather-edit"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="form-check check-tables">
                                                    <input class="form-check-input" type="checkbox" value="something">
                                                </div>
                                            </td>
                                            <td>PRE2213</td>
                                            <td>
                                                <h2 class="table-avatar">
                                                   
                                                    <a href="student-details.html">Malynne</a>
                                                </h2>
                                            </td>
                                            <td>8 A</td>
                                            <td>3 June 2010</td>
                                            <td>Fields Malynne</td>
                                            <td>242 362 3100</td>
                                            <td>Bacardi Rd P.O. Box N-4880, New Providence</td>
                                            <td class="text-end">
                                                <div class="actions ">
                                                    <a href="javascript:;" class="btn btn-sm bg-success-light me-2 ">
                                                        <i class="feather-eye"></i>
                                                    </a>
                                                    <a href="edit-student.html" class="btn btn-sm bg-danger-light">
                                                        <i class="feather-edit"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="form-check check-tables">
                                                    <input class="form-check-input" type="checkbox" value="something">
                                                </div>
                                            </td>
                                            <td>PRE2143</td>
                                            <td>
                                                <h2 class="table-avatar">
                                                   
                                                    <a href="student-details.html">Levell Scott</a>
                                                </h2>
                                            </td>
                                            <td>10 A</td>
                                            <td>12 Apr 2002</td>
                                            <td>Jeffrey Scott</td>
                                            <td>026 7318 4366</td>
                                            <td>P.O. Box: 41, Gaborone</td>
                                            <td class="text-end">
                                                <div class="actions ">
                                                    <a href="javascript:;" class="btn btn-sm bg-success-light me-2 ">
                                                        <i class="feather-eye"></i>
                                                    </a>
                                                    <a href="edit-student.html" class="btn btn-sm bg-danger-light">
                                                        <i class="feather-edit"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="form-check check-tables">
                                                    <input class="form-check-input" type="checkbox" value="something">
                                                </div>
                                            </td>
                                            <td>PRE2431</td>
                                            <td>
                                                <h2 class="table-avatar">
                                               
                                                    <a href="student-details.html">Minnie</a>
                                                </h2>
                                            </td>
                                            <td>11 C</td>
                                            <td>24 Feb 2000</td>
                                            <td>J Shaffer</td>
                                            <td>952 512 4909</td>
                                            <td>4771 Oral Lake Road, Golden Valley</td>
                                            <td class="text-end">
                                                <div class="actions ">
                                                    <a href="javascript:;" class="btn btn-sm bg-success-light me-2 ">
                                                        <i class="feather-eye"></i>
                                                    </a>
                                                    <a href="edit-student.html" class="btn btn-sm bg-danger-light">
                                                        <i class="feather-edit"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                       
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>

    <!-- Estrutura do modal -->
    <div id="myModal" class="modal">
        <div class="modal-content">
           
             @include('admin.triagem.modal-triagem-create')
              <button class="close-btn" id="closeModal">&times;Cancelar</button>
        </div>
    </div>
    <style>
        /* Fundo do modal */
        .modal {
            display: none;
            /* Oculto por padrão */
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.5);
        }

        /* Conteúdo do modal */
        .modal-content {
            background-color: #fff;
            margin: 2% auto;
            padding: 20px;
            border-radius: 8px;
            position: relative;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            animation: slideDown 0.3s ease-out;
        }

        /* Animação de abertura */
        @keyframes slideDown {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Botão de fechar */
        .close-btn {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 20px;
            font-weight: bold;
            cursor: pointer;
            border: none;
            background: none;
        }
    </style>
    <script>
        const modal = document.getElementById("myModal");
        const openBtn = document.getElementById("openModal");
        const closeBtn = document.getElementById("closeModal");

        // Abrir modal
        openBtn.addEventListener("click", () => {
            modal.style.display = "block";
        });

        // Fechar modal ao clicar no "X"
        closeBtn.addEventListener("click", () => {
            modal.style.display = "none";
        });

        // Fechar modal ao clicar fora do conteúdo
        window.addEventListener("click", (e) => {
            if (e.target === modal) {
                modal.style.display = "none";
            }
        });
    </script>
@endsection

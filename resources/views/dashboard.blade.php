@extends('admin.admin-common')
@section('content')


<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Dashboard</h1>
                </div>
                <div class="col-sm-6">

                </div>
            </div>
        </div>
        <!-- /.container-fluid -->
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Default box -->
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3 col-3">
                    <div class="small-box card bg-danger">
                        <div class="inner cst-inner">
                            <i class="fa fa-file text-white"></i>
                            <p>Total Parts</p>
                            <h3 style="font-size: 1.2rem !important;">{{ $totalParts }}</h3>
                        </div>
                        <div class="icon">
                            <i class="ion ion-bag"></i>
                        </div>

                    </div>
                </div>

                <div class="col-lg-3 col-3">
                    <div class="small-box card bg-primary">
                        <div class="inner cst-inner">
                            <i class="fa fa-tag text-white"></i>

                              <p>Total Models</p>
                            <h3 style="font-size: 1.2rem !important;">{{ $totalModels }}</h3>

                        </div>
                        <div class="icon">
                            <i class="ion ion-stats-bars"></i>
                        </div>

                    </div>
                </div>

                <div class="col-lg-3 col-3">
                    <div class="small-box card bg-success">
                        <div class="inner cst-inner">
                            <i class="fa fa-file-archive text-white"></i>

                              <p>Common Part Groups</p>
                            <h3 style="font-size: 1.2rem !important;">{{ $totalCommonParts }}</h3>

                        </div>
                        <div class="icon">
                            <i class="ion ion-stats-bars"></i>
                        </div>

                    </div>
                </div>

                <div class="col-lg-3 col-3">
                    <div class="small-box card bg-yellow">
                        <div class="inner cst-inner">
                            <i class="fa fa-file-archive text-white"></i>

                              <p class="text-white">Catalog Groups</p>
                            <h3 class="text-white" style="font-size: 1.2rem !important;">{{ $totalCatalog }}</h3>

                        </div>
                        <div class="icon">
                            <i class="ion ion-stats-bars"></i>
                        </div>

                    </div>
                </div>

                <div class="col-lg-3 col-3">
                    <div class="small-box card bg-yellow">
                        <div class="inner cst-inner">
                            <i class="fa fa-user text-white"></i>

                              <p class="text-white">Sundry Creditors</p>
                            <h3 class="text-white" style="font-size: 1.2rem !important;">{{ $creditors }}</h3>

                        </div>
                        <div class="icon">
                            <i class="ion ion-stats-bars"></i>
                        </div>

                    </div>
                </div>

                <div class="col-lg-3 col-3">
                    <div class="small-box card bg-success">
                        <div class="inner cst-inner">
                            <i class="fa fa-user text-white"></i>

                              <p class="text-white">Sundry Debtors</p>
                            <h3 class="text-white" style="font-size: 1.2rem !important;">{{ $debtors }}</h3>

                        </div>
                        <div class="icon">
                            <i class="ion ion-stats-bars"></i>
                        </div>

                    </div>
                </div>

                <div class="col-lg-3 col-3">
                    <div class="small-box card bg-primary">
                        <div class="inner cst-inner">
                            <i class="fa fa-user text-white"></i>

                              <p class="text-white">Engineers</p>
                            <h3 class="text-white" style="font-size: 1.2rem !important;">{{ $engineers }}</h3>

                        </div>
                        <div class="icon">
                            <i class="ion ion-stats-bars"></i>
                        </div>

                    </div>
                </div>

                <div class="col-lg-3 col-3">
                    <div class="small-box card bg-danger">
                        <div class="inner cst-inner">
                            <i class="fa fa-user text-white"></i>

                              <p class="text-white">Vendors</p>
                            <h3 class="text-white" style="font-size: 1.2rem !important;">{{ $vendors }}</h3>

                        </div>
                        <div class="icon">
                            <i class="ion ion-stats-bars"></i>
                        </div>

                    </div>
                </div>

                <div class="col-lg-3 col-3">
                    <div class="small-box card bg-success">
                        <div class="inner cst-inner">
                            <i class="fa fa-user text-white"></i>

                              <p class="text-white">Customers</p>
                            <h3 class="text-white" style="font-size: 1.2rem !important;">{{ $customers }}</h3>

                        </div>
                        <div class="icon">
                            <i class="ion ion-stats-bars"></i>
                        </div>

                    </div>
                </div>



                <!--<div class="col-lg-4 col-6">							-->
                <!--    <div class="small-box card">-->
                <!--        <div class="inner cst-inner">-->
                <!--            <i class="fa fa-bookmark text-success"></i>-->
                <!--            <p>Total Groups</p>-->
                <!--            <h3>{{ $totalGroups }}</h3>-->
                <!--        </div>-->
                <!--        <div class="icon">-->
                <!--            <i class="ion ion-person-add"></i>-->
                <!--        </div>-->

                <!--    </div>-->
                <!--</div>-->
            </div>
        </div>
        <!-- /.card -->
    </section>
    <!-- /.content -->
</div>

@endsection

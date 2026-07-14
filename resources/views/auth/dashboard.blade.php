@extends('admin.admin-common')
@section('content')


   <!-- Content Wrapper. Contains page content -->
   <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid my-2">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Part Availability</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="create-category.html" class="btn btn-primary">New Category</a>
                </div>
            </div>
        </div>
        <!-- /.container-fluid -->
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Default box -->
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex">
                        <div class="input-group input-group align-items-center ">
                            <p for="part_name" class="my-0 fw-600 font-small mr-2">Part No</p>
                            <input type="text" name="part_name" class="form-control float-left br-025" placeholder="2456">

                            <p for="part_name" class="my-0 fw-600 font-small mr-2 ml-4">Quantity</p>
                            <input type="text" name="part_name" class="form-control float-left br-025" placeholder="1">

                          </div>
                          <div class="input-group input-group justify-content-start mx-4">
                            <button type="submit" class="btn btn-primary">
                              <i class="fas fa-search"></i>
                            </button>
                          </div>
                    </div>
                </div>

                <!-- first section -->
                <div class="card-body table-responsive p-0">
                    <div class="row mx-auto">
                        <div class="col-md-3 d-flex px-0">
                            <div class="part_name p-label">
                                Part Name
                            </div>
                            <div class="part_name p-vary">
                                PIN-MASTER
                            </div>
                        </div>
                        <div class="col-md-3 d-flex px-0">
                            <div class="part_name p-label">
                                Service Interval
                            </div>
                            <div class="part_name p-vary">

                            </div>
                        </div>
                        <div class="col-md-3 d-flex px-0">
                            <div class="part_name p-label">
                                Air Transport
                            </div>
                            <div class="part_name p-vary">
                                Yes
                            </div>
                        </div>
                        <div class="col-md-3 d-flex px-0">
                            <div class="part_name p-label">
                                List Price
                            </div>
                            <div class="part_name p-vary">
                                1152.00 (INR)
                            </div>
                        </div>
                    </div>
                    <div class="row mx-auto">
                        <div class="col-md-3 d-flex px-0">
                            <div class="part_name p-label">
                                Package Size
                            </div>
                            <div class="part_name p-vary">
                                280 x 40 x 40 (LWH)
                            </div>
                        </div>
                        <div class="col-md-3 d-flex px-0">
                            <div class="part_name p-label">
                                Net Weight
                            </div>
                            <div class="part_name p-vary">
                                1.9 kg
                            </div>
                        </div>
                        <div class="col-md-3 d-flex px-0">
                            <div class="part_name p-label">
                                CBM
                            </div>
                            <div class="part_name p-vary">
                                307.57 cm3
                            </div>
                        </div>
                        <div class="col-md-3 d-flex px-0">
                            <div class="part_name p-label">
                                Net Price
                            </div>
                            <div class="part_name p-vary">
                                1152.00
                            </div>
                        </div>
                    </div>
                    <div class="row mx-auto">
                        <div class="col-md-3 d-flex px-0">
                            <div class="part_name p-label">
                                Frequency
                            </div>
                            <div class="part_name p-vary">
                                More Than 9 Months A Year
                            </div>
                        </div>
                        <div class="col-md-3 d-flex px-0">
                            <div class="part_name p-label">
                               Sales Lot Qty
                            </div>
                            <div class="part_name p-vary">
                                0
                            </div>
                        </div>
                        <div class="col-md-3 d-flex px-0">
                            <div class="part_name p-label">
                                HS Code
                            </div>
                            <div class="part_name p-vary">

                            </div>
                        </div>
                        <div class="col-md-3 d-flex px-0">
                            <div class="part_name p-label">
                               Stock Order
                            </div>
                            <div class="part_name p-vary">
                                892.80 ( 22.50% )
                            </div>
                        </div>
                    </div>
                    <div class="row mx-auto">
                        <div class="col-md-3 d-flex px-0">
                            <div class="part_name p-label">
                                Availability
                            </div>
                            <div class="part_name p-vary">
                                0
                            </div>
                        </div>
                        <div class="col-md-3 d-flex px-0">
                            <div class="part_name p-label">
                               Supplied ?
                            </div>
                            <div class="part_name p-vary">
                                <span>Yes</span>
                            </div>
                        </div>
                        <div class="col-md-3 d-flex px-0">
                            <div class="part_name p-label p_name_small">
                                Under Promotion
                            </div>
                            <div class="part_name p-vary">

                            </div>
                        </div>
                        <div class="col-md-3 d-flex px-0">
                            <div class="part_name p-label p_name_small">
                               Emergency Order
                            </div>
                            <div class="part_name p-vary">
                               1004.40 ( 12.81% )
                            </div>
                        </div>
                    </div>
                    <div class="row mx-auto">
                        <div class="custom-row d-flex px-0">
                            <div class="part_name p-labelc">
                                Supply Schedule
                            </div>

                        </div>
                        <div class="custom-row-2 px-0">
                            <div class="part_name p-fullw">
                                CE Pune:0 / CE Kolkata 0 / CE Bangalore:0 / CE Guwahati:0 / CE Haryana:0
                            </div>
                        </div>
                        <div class="col-md-3 d-flex px-0">
                            <div class="part_name p-label p_name_small">
                               Machine Down Order
                            </div>
                            <div class="part_name p-vary">
                                1026.72 ( 10.88 % )
                            </div>
                        </div>

                    </div>

                    <div class="row mx-auto">
                        <div class="custom-row d-flex px-0">
                            <div class="part_name p-labelc">
                                Remarks
                            </div>

                        </div>
                        <div class="custom-row-2 px-0">
                            <div class="part_name p-fullw">
                                &nbsp;
                            </div>
                        </div>
                        <div class="col-md-3 d-flex px-0">
                            <div class="part_name p-label p_name_small">

                            </div>
                            <div class="part_name p-vary">

                            </div>
                        </div>

                    </div>

                </div>

                <!-- second section -->
                <div class="card-body table-responsive p-0 my-3">
                    <div class="row mx-auto">
                        <!-- common parts left -->
                         <div class="col-md-6 ">
                         <div class="common-parts-section">
                            <div class="c_heading sec-h5">
                                <h5>Common Parts</h5>
                            </div>
                            <div class="row-height">
                            <div class="row" style="margin-left: auto; margin-right: auto;">
                                <div class="col-1 px-0">
                                  <span class="p-label-2">No</span>
                                  <p class="p-vary-2 text-center">1</p>
                                </div>
                                <div class="col-3 px-0">
                                  <span class="p-label-2">Com. Part No</span>
                                  <p class="p-vary-2 text-center">1234-2345-6789</p>
                                </div>
                                <div class="col-3 px-0">
                                  <span class="p-label-2">Com. Part Name</span>
                                  <p class="p-vary-2 text-center">Trusty Tahr</p> <!-- Displaying default value -->
                                </div>
                                <div class="col-3 px-0">
                                    <span class="p-label-2">Sub Part</span>
                                    <select id="niv1" data-child="niv2" class="selectdata form-control custom-select p-vary-2 text-center" onchange="updateFields()">
                                        <option value="select" disabled selected>Select Sub Part</option>
                                      <option  value="piston">Piston</option>
                                      <option  value="cover-head-end">Cover Head End</option>
                                      <option  value="screw-grub">Screw Grub</option>
                                      <option  value="ring-snap">Ring Snap</option>
                                      <option  value="bush">Bush</option>
                                      <option  value="seal-kit">Seal Kit</option>
                                    </select>
                                  </div>
                                <div class="col-2 px-0">
                                  <span class="p-label-2">Build</span>
                                  <p class="p-vary-2 text-center color-red fw-600">Improved</p> <!-- Displaying default value -->
                                </div>
                              </div>
                            </div>

                         </div>
                        </div>
                         <!-- Model & Catalog right -->
                         <div class="col-md-6">
                            <div class="model-catalog-section">
                                <div class="mc_heading sec-h5">
                                    <h5>Model & Catalog</h5>
                                </div>
                                <!-- Placeholder for dynamic rows -->
                                <div id="modelCatalogRows">
                                    <!-- Dynamic rows will be injected here -->
                                    <!-- We will only update the content here, not the entire row -->
                                    <div class="row-height">
                                    <div class="row mx-auto" id="modelRow1">
                                        <div class="col-1 px-0">
                                            <span class="p-label-2">No</span>
                                            <p class="p-vary-2 text-center"></p>
                                        </div>
                                        <div class="col-3 px-0">
                                            <span class="p-label-2">Model No</span>
                                            <p id="modelNo" class="p-vary-2 text-center"></p> <!-- Default value -->
                                        </div>
                                        <div class="col-2 px-0">
                                            <span class="p-label-2">Group</span>
                                            <p id="group" class="p-vary-2 text-center"></p> <!-- Default value -->
                                        </div>
                                        <div class="col-6 px-0">
                                            <span class="p-label-2">Group Name</span>
                                            <p id="groupName" class="p-vary-2 text-center"></p> <!-- Default value -->
                                        </div>
                                    </div>
                                    </div>
                                </div>
                    </div>
                </div>

            </div>


            <!-- third section -->
             <!-- second section -->
             <div class="card-body table-responsive p-0 my-3">
                <div class="row mx-auto">
                    <!-- common parts left -->
                     <div class="col-md-6 ">
                     <div class="common-parts-section">
                        <div class="c_heading sec-h5">
                            <h5>Development Parts</h5>
                        </div>
                        <div class="row-height">
                        <div class="row" style="margin-left: auto; margin-right: auto;">
                            <div class="col-1 px-0">
                              <span class="p-label-2">No</span>
                            </div>
                            <div class="col-4 px-0">
                              <span class="p-label-2">Part No</span>
                            </div>
                            <div class="col-4 px-0">
                              <span class="p-label-2">Part Name</span>
                            </div>
                            <div class="col-3 px-0">
                              <span class="p-label-2">Remarks</span>

                            </div>
                          </div>
                        </div>

                     </div>
                    </div>
                     <!-- Model & Catalog right -->
                     <div class="col-md-6">
                        <div class="model-catalog-section">
                            <div class="mc_heading sec-h5">
                                <h5>Notice</h5>
                            </div>
                            <div id="modelCatalogRows">
                                <div class="row-height">
                                <div class="row mx-auto" id="modelRow1">
                                    <div class="col-1 px-0">
                                        <span class="p-label-2">No</span>
                                    </div>
                                    <div class="col-8 px-0">
                                        <span class="p-label-2">Notice</span>
                                    </div>
                                    <div class="col-3 px-0">
                                        <span class="p-label-2">Attachment</span>
                                    </div>

                                </div>
                                </div>
                            </div>
                </div>
            </div>

        </div>


        </div>
        <!-- /.card -->
    </section>
    <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    <footer class="main-footer">

        <strong>Copyright &copy;2025 Example App All rights reserved.
    </footer>

</div>
<!-- ./wrapper -->

@endsection

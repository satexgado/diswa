@extends('layouts.interface')

@section('title','Trajets')
@section('content')
<div class="c-toolbar u-mb-medium">


    <nav class="c-toolbar__nav u-mr-auto">
        <a class="c-toolbar__nav-item is-active" href="#tab1">Tous les trajets</a>
    </nav>

    <a class="c-btn c-btn--success u-ml-auto u-hidden-down@mobile" href="{{ route('trajets.create') }}">
        <i class="fa fa-plus u-mr-xsmall u-opacity-medium"></i>Nouveau trajets
    </a>
</div>
<div class="container">
    <div class="row u-mb-large">
        <div class="col-sm-12">
            <div class="c-table-responsive@desktop">
            <table class="c-table">

                <caption class="c-table__title">
                    Liste des trajets
                </caption>

                <thead class="c-table__head c-table__head--slim">
                    <tr class="c-table__row">
                        <th class="c-table__cell c-table__cell--head">Type</th>
                        <th class="c-table__cell c-table__cell--head">Date de depart</th>
                        <th class="c-table__cell c-table__cell--head">Nombre de place</th>
                        <th class="c-table__cell c-table__cell--head">Prix</th>
                        <th class="c-table__cell c-table__cell--head">Depart</th>
                        <th class="c-table__cell c-table__cell--head">Arrivée</th>
                        <th class="c-table__cell c-table__cell--head">
                            <span class="u-hidden-visually">Actions</span>
                        </th>
                    </tr>
                </thead>

                <tbody>
                    <tr class="c-table__row c-table__row--danger">
                        <td class="c-table__cell">New Dashboard
                            <small class="u-block u-text-mute">Google</small>
                        </td>

                        <td class="c-table__cell">17th Oct, 17
                            <small class="u-block u-text-danger">Overdue</small>
                        </td>

                        <td class="c-table__cell">$4,670
                            <small class="u-block u-text-mute">Paid</small>
                        </td>

                        <td class="c-table__cell">$4,670
                            <small class="u-block u-text-mute">Paid</small>
                        </td>

                        <td class="c-table__cell">
                            <i class="fa fa-circle-o u-color-info u-mr-xsmall"></i>Early Stages
                        </td>

                        <td class="c-table__cell">
                            <i class="fa fa-circle-o u-color-info u-mr-xsmall"></i>Early Stages
                        </td>

                        <td class="c-table__cell u-text-right">
                            <div class="c-dropdown dropdown">
                                <button class="c-btn c-btn--secondary has-dropdown dropdown-toggle" id="dropdownMenuButton1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Actions</button>

                                <div class="c-dropdown__menu dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                    <a class="c-dropdown__item dropdown-item" href="#">Edit Profile</a>
                                    <a class="c-dropdown__item dropdown-item" href="#">View Activity</a>
                                    <a class="c-dropdown__item dropdown-item" href="#">Manage Roles</a>
                                </div>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
            </div>

            <nav class="c-pagination u-mt-small u-justify-between">
                <a class="c-pagination__control" href="#">
                    <i class="fa fa-caret-left"></i>
                </a>

                <p class="c-pagination__counter">Page 2 of 3</p>

                <a class="c-pagination__control" href="#">
                    <i class="fa fa-caret-right"></i>
                </a>
            </nav>
        </div>
    </div><!-- // .row -->
</div>
@endsection

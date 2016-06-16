<h4>Idiomas</h4>
<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <button class="btn btn-xs btn-info btn-labeled fa fa-plus" v-on:click.prevent="addIdioma()">Agregar</button>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <table class="table table-responsive table-bordered">
            <thead>
            <tr>
                <th width="30%">Idioma</th>
                <th width="20%">Nivel</th>
                <th width="40%">Institución</th>
                <th width="10%">Control</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="idioma in idiomas">
                <td>
                    <div class="form-group">
                        <input type="text" class="form-control" v-model="idioma.idioma"
                               placeholder="Idioma">
                    </div>
                </td>
                <td>
                    <div class="form-group">
                        <input type="text" class="form-control" v-model="idioma.nivel"
                               placeholder="Nivel">
                    </div>
                </td>
                <td>
                    <div class="form-group">
                        <input type="text" class="form-control" v-model="idioma.lugar"
                               placeholder="Institución">
                    </div>
                </td>
                <td>
                    <button class="btn btn-xs btn-danger btn-labeled fa fa-remove"
                            v-on:click.prevent="idiomas.$remove(idioma)">Eliminar
                    </button>
                </td>
            </tr>
            </tbody>
        </table>
    </div>
</div>

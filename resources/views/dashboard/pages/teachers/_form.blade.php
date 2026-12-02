<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            
            <x-form.input id="name" name="name" type="text" label="ادخل اسم المعلم" :value="$teacher->name"/>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
         <x-form.input id="teacher_number" name="employee_number" type="text" label="ادخل رقم المعلم" :value="$teacher->employee_number" />

        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">

        <x-form.input id="email" name="email"  label="ادخل البريد الالكتروني" :value="$teacher->email" />
                    
        </div>

    </div>
    <div class="col-md-6">
        <div class="form-group">
            <x-form.select 
            id="department_id" 
            name="department_id" 
            label="اختر القسم" 
            :options="$departments" 
            :selected="$teacher->department_id"/>
        </div>
    </div>
<div class="col-md-6">
    <div class="form-group">

        <x-form.input 
        id="password" 
        name="password" 
        type="password" 
        :label="$teacher->exists ? 'كلمة المرور اتركها فارغة ان لم ترد تغييرها': 'كلمة المرور'" 
        value="" 
        />
    </div>
    <div class="form-group">

        <x-form.input 
        id="password_confirmation" 
        name="password_confirmation" 
        type="password" 
        :label="$teacher->exists ? 'تاكيد كلمة المرور اتركها فارغة ان لم ترد تغييرها': 'تاكيد كلمة المرور'" 
        value="" 
        />
    </div>
</div>
    

</div>
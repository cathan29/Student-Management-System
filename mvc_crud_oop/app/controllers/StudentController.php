<?php
class StudentController {
    private $model;
    private $validator;
    public function __construct(StudentModel $m, Validator $v){ $this->model=$m; $this->validator=$v; }

    public function paginate($p){ return $this->model->paginate($p['search']??'',(int)($p['page']??1),(int)($p['perPage']??10),$p['sort']??null,$p['dir']??'ASC'); }

    public function store($in){
        $this->validator->required('student_id',$in['student_id']??'');
        $this->validator->required('fullname',$in['fullname']??'');
        $this->validator->pattern('student_id',$in['student_id']??'','/^[A-Z]{3}-\d{4}-\d{3}$/','Invalid ID format.');
        $this->validator->unique('student_id',$in['student_id']??'','students','student_id');
        if($this->validator->hasErrors()) return ['status'=>'error','errors'=>$this->validator->getErrors()];
        $id=$this->model->create([
            'student_id'=>$in['student_id'],
            'fullname'=>$in['fullname'],
            'phone'=>$in['phone']??null,
            'course_code'=>$in['course_code']??null
        ]);
        return ['status'=>'success','id'=>$id];
    }

    public function update($id,$in){
        $this->validator->required('student_id',$in['student_id']??'');
        $this->validator->required('fullname',$in['fullname']??'');
        $this->validator->pattern('student_id',$in['student_id']??'','/^[A-Z]{3}-\d{4}-\d{3}$/','Invalid ID format.');
        $this->validator->unique('student_id',$in['student_id']??'','students','student_id',$id);
        if($this->validator->hasErrors()) return ['status'=>'error','errors'=>$this->validator->getErrors()];
        $this->model->update($id,[
            'student_id'=>$in['student_id'],
            'fullname'=>$in['fullname'],
            'phone'=>$in['phone']??null,
            'course_code'=>$in['course_code']??null
        ]);
        return ['status'=>'success'];
    }

    public function destroy($id){ $this->model->delete($id); return ['status'=>'success']; }
}
?>

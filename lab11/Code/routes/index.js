
var express = require('express');
var router = express.Router();

const mongoose = require('mongoose');

// Kết nối MongoDB
mongoose.connect('mongodb://127.0.0.1:27017/webnhom4')
    .then(() => {
        console.log('Ket noi MongoDB thanh cong!');
    })
    .catch(err => {
        console.error('Loi ket noi MongoDB:', err);
    });

// Khai báo Schema
const userSchema = new mongoose.Schema({
    name: String,
    age: Number
});

// Tạo Model
const user = mongoose.model('user', userSchema);

// Hiển thị danh sách người dùng
router.get('/', async function(req, res, next) {
    try {
        res.set('Cache-Control', 'no-store');

        const userFind = await user.find().sort({
            _id: -1
        });

        console.log('Tong so nguoi dung:', userFind.length);

        res.render('index', {
            ds: userFind
        });

    } catch (err) {
        console.error('Loi hien thi:', err.message);
        next(err);
    }
});


// Xóa người dùng theo ID
router.get('/form-delete/:id', async function(req, res, next) {
    try {
        const deletedUser = await user.findByIdAndDelete(
            req.params.id
        );

        if (!deletedUser) {
            return res.status(404).send(
                'Khong tim thay nguoi dung'
            );
        }

        res.redirect('/');
    } catch (err) {
        next(err);
    }
});





// Gọi form thêm người dùng
router.get('/form-add', function(req, res, next) {
    res.render('form-add');
});

// Xử lý thêm người dùng
router.post('/add', async function(req, res, next) {
    try {
        const newUser = await user.create({
            name: req.body.name,
            age: req.body.age
        });

        console.log('Them thanh cong:', newUser);
        console.log('ID:', newUser._id);

        res.redirect(303, '/');

    } catch (err) {
        console.error('Loi them du lieu:', err.message);
        next(err);
    }
});


// Hiển thị form cập nhật
router.get('/form-update/:id', async function(req, res, next) {
    try {
        const userFind = await user.findById(
            req.params.id
        );

        if (!userFind) {
            return res.status(404).send(
                'Khong tim thay nguoi dung'
            );
        }

        res.render('form-update', {
            user: userFind
        });
    } catch (err) {
        next(err);
    }
});


// Xử lý cập nhật người dùng
router.post('/update', async function(req, res, next) {
    try {
        const updatedUser = await user.findByIdAndUpdate(
            req.body.id,
            {
                $set: {
                    name: req.body.name,
                    age: req.body.age
                }
            }
        );

        if (!updatedUser) {
            return res.status(404).send(
                'Khong tim thay nguoi dung'
            );
        }

        res.redirect('/');
    } catch (err) {
        next(err);
    }
});

module.exports = router;
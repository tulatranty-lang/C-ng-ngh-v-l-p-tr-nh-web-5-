const mongoose = require('mongoose');

const userSchema = new mongoose.Schema({
    name: String,
    age: Number
});

const user = mongoose.model('user', userSchema);

const createUser = async () => {
    try {
        await mongoose.connect(
            'mongodb://127.0.0.1:27017/webnhom4'
        );

        const result = await user.create([
            { name: "le", age: 41 },
            { name: "the", age: 22 }
        ]);

        console.log("Create user:", result);
    } catch (err) {
        console.log(err);
    } finally {
        await mongoose.disconnect();
    }
};

createUser();